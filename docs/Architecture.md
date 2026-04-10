# users-tasks-app — architecture overview

## What the app is

A **Laravel** multi-user task manager: register/login, then create, list, view, edit, and delete tasks per user. The stack covers HTTP routing, sessions, auth, Eloquent, cache, queues, scheduling, and Blade views.

---

## Request lifecycle

1. **`public/index.php`** boots Laravel and dispatches the HTTP request.
2. **`bootstrap/app.php`** registers **web** routes (`routes/web.php`), **console** routes (`routes/console.php`), and **`/up`** health.
3. **`routes/web.php`**:
    - **`/`** — authenticated users → redirect to task list; guests → `welcome` view.
    - **Guest** — login/register (GET + POST).
    - **`auth` middleware** — logout + **`tasks` resource** → `TaskController`.

Flow: **routing → middleware → controller → service/model → view or redirect**.

---

## Authentication

- **`App\Http\Controllers\Auth\LoginController`** — login form, session auth, logout.
- **`App\Http\Controllers\Auth\RegisterController`** — registration.
- **`App\Models\User`** — `Authenticatable`, hashed `password`, **`tasks()`** `HasMany` relation.
- Migrations under **`database/migrations/`** — `users` plus Laravel defaults (sessions, cache, jobs, etc.).

Task routes require **`auth`**; guests only see welcome + auth pages.

---

## Tasks — HTTP layer

**`App\Http\Controllers\TaskController`**:

- Calls **`$this->authorize(...)`** with **`Task`** / task instance.
- Validates input on **store** / **update**.
- Delegates to **`App\Services\TaskService`**.
- Returns Blade views or redirects with flash **`status`**.

**`App\Policies\TaskPolicy`**: users may **view/update/delete** only tasks where **`user_id`** matches. **`viewAny`** / **create** are allowed for any authenticated user (scoping is enforced by queries + instance policy).

---

## Tasks — domain and database

**`App\Models\Task`**:

- Fillable: `user_id`, `title`, `description`, `status`, `due_at`, `completed_at`.
- Casts `due_at` / `completed_at` as datetimes.
- **`isCompleted()`** — `status === 'completed'`.
- **`booted()`** — on update, when **status** changes **to** `completed`, dispatches **`App\Events\TaskCompleted`**.

**`database/migrations/2026_04_09_183844_create_tasks_table.php`**: FK to `users`, indexes on `(user_id, status)` and `due_at`.

---

## TaskService — logic and caching

**`App\Services\TaskService`**:

- **`listForUser`** — paginated tasks: pending before completed, then `due_at`, then `created_at`. Cached via **`Cache::remember`** with a **version key** per user (`tasks:list:ver:user:{id}`) so invalidation bumps version instead of deleting many keys.
- **`findCached`** — short-lived cache for a single task on **show** (returns `null` if task not owned by user).
- **`create`** — runs **`CreateTaskPipeline`**, invalidates caches, dispatches **`TaskCreated`**.
- **`update`** — sets **`completed_at`** when marking completed; clears it when reverting to pending; saves; invalidates caches.
- **`delete`** — deletes task; invalidates caches.
- **`forgetUserTaskCaches`** — increments list version; forgets item key when a task is provided.

---

## Creating a task — pipeline

**`App\Pipelines\Tasks\CreateTaskPipeline`** runs Laravel **`Pipeline`** on **`CreateTaskPayload`**:

1. **`NormalizeTaskInput`** — trim title/description.
2. **`ValidateTaskInput`** — Laravel validator (mirrors HTTP rules); throws **`ValidationException`** on failure.
3. **`PersistTask`** — **`$payload->user->tasks()->create([...])`**, attaches **`Task`** to payload.

After success, **`TaskService::create`** dispatches **`TaskCreated`**.

---

## Events, listeners, notifications

Registered in **`App\Providers\AppServiceProvider::boot()`**:

| Event               | Listener                          | Purpose                                                                                                   |
| ------------------- | --------------------------------- | --------------------------------------------------------------------------------------------------------- |
| **`TaskCreated`**   | **`SendTaskCreatedNotification`** | **Queued**: user notification via **`TaskCreatedNotification`**.                                          |
| **`TaskCompleted`** | **`InvalidateUserTaskCache`**     | Ensures cache invalidation when completion is detected on the model (not only via `TaskService::update`). |

**`App\Jobs\SendDueTaskRemindersJob`** (**`ShouldQueue`**): finds **pending** tasks with **`due_at`** between **now** and **now + 1 day**, notifies each user with **`TaskDueReminderNotification`**. Uses **`notifications`** table migration if using database notifications.

---

## Scheduling

**`routes/console.php`**:

- **`SendDueTaskRemindersJob`** — **daily at 09:00** (requires **`php artisan schedule:run`** via cron + **queue worker**).
- **`tasks:prune-cache`** — **weekly**; **`App\Console\Commands\PruneTaskListCache`** bumps list cache version for **all users**.

---

## Views

**`resources/views/`** — `layouts/app.blade.php`, auth views, **`tasks/*.blade.php`** for CRUD.

---

## Tests and factories

- **`tests/Feature/TaskCrudTest.php`** — feature tests for task CRUD (with auth/factories as configured).
- **`database/factories/TaskFactory.php`**, **`UserFactory.php`**.

---

## How it fits together (flow)

**Raster export** (regenerate after editing `architecture-flow.mmd`):

```bash
npx -y @mermaid-js/mermaid-cli@latest -i docs/architecture-flow.mmd -o docs/architecture-flow.png -b white -w 1200 -H 900
```

![Architecture flow](architecture-flow.png)

The same diagram as **Mermaid** source (editable; also renders on GitHub and in many Markdown previews):

```mermaid
flowchart TB
  subgraph HTTP
    R[web.php]
    TC[TaskController]
    AC[Auth controllers]
  end
  subgraph Domain
    TS[TaskService]
    CTP[CreateTaskPipeline]
    TM[Task model]
    UM[User model]
  end
  subgraph Infra
    Cache[(Cache)]
    DB[(Database)]
    Queue[Queue]
  end
  R --> TC
  R --> AC
  TC --> Policy[TaskPolicy]
  TC --> TS
  TS --> CTP
  CTP --> TM
  TS --> Cache
  TS --> TM
  TM --> DB
  UM --> DB
  TS -->|TaskCreated| E1[Events]
  TM -->|TaskCompleted| E2[Events]
  E1 --> L1[SendTaskCreatedNotification]
  E2 --> L2[InvalidateUserTaskCache]
  L1 --> Queue
  Sched[Schedule] --> Job[SendDueTaskRemindersJob]
  Job --> Queue
```

---

## Running in production-like setups

- Run **migrations**.
- Run a **queue worker** for queued listeners and **`SendDueTaskRemindersJob`**.
- Configure **cron** (or another scheduler) to run **`php artisan schedule:run`** every minute.

** To generate the PNG anytime **
npx -y @mermaid-js/mermaid-cli@latest -i docs/architecture-flow.mmd -o docs/architecture-flow.png -b white -w 1200 -H 900
