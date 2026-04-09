<?php

namespace App\Services;

use App\Events\TaskCreated;
use App\Models\Task;
use App\Models\User;
use App\Pipelines\Tasks\CreateTaskPayload;
use App\Pipelines\Tasks\CreateTaskPipeline;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class TaskService
{
    private const LIST_CACHE_TTL_SECONDS = 60;

    private const TASK_CACHE_TTL_SECONDS = 300;

    public function __construct(
        private readonly CreateTaskPipeline $createTaskPipeline,
    ) {}

    public function listForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        $page = max(1, (int) request()->input('page', 1));
        $ver = $this->listCacheVersion($user);
        $key = $this->listCacheKey($user).":v{$ver}:page:{$page}:per:{$perPage}";

        return Cache::remember($key, self::LIST_CACHE_TTL_SECONDS, function () use ($user, $perPage) {
            return $user->tasks()
                ->orderByRaw("CASE WHEN status = 'completed' THEN 1 ELSE 0 END")
                ->orderBy('due_at')
                ->orderByDesc('created_at')
                ->paginate($perPage);
        });
    }

    public function findCached(User $user, Task $task): ?Task
    {
        if ($task->user_id !== $user->id) {
            return null;
        }

        $key = $this->taskCacheKey($user, $task);

        return Cache::remember($key, self::TASK_CACHE_TTL_SECONDS, fn () => $task->fresh());
    }

    public function create(
        User $user,
        string $title,
        ?string $description,
        ?\DateTimeInterface $dueAt,
    ): Task {
        $payload = new CreateTaskPayload($user, $title, $description, $dueAt);
        $result = $this->createTaskPipeline->run($payload);
        $task = $result->task;
        if ($task === null) {
            throw new \RuntimeException('Task was not persisted.');
        }

        $this->forgetUserTaskCaches($user);
        TaskCreated::dispatch($task);

        return $task;
    }

    public function update(User $user, Task $task, array $data): Task
    {
        if (isset($data['status']) && $data['status'] === 'completed' && ($task->status !== 'completed')) {
            $data['completed_at'] = now();
        }
        if (isset($data['status']) && $data['status'] === 'pending') {
            $data['completed_at'] = null;
        }

        $task->fill($data);
        $task->save();

        $this->forgetUserTaskCaches($user, $task);

        return $task->fresh();
    }

    public function delete(User $user, Task $task): void
    {
        $task->delete();
        $this->forgetUserTaskCaches($user);
    }

    public function forgetUserTaskCaches(User $user, ?Task $task = null): void
    {
        Cache::increment($this->listCacheVersionKey($user));
        if ($task !== null) {
            Cache::forget($this->taskCacheKey($user, $task));
        }
    }

    public function listCacheKey(User $user): string
    {
        return 'tasks:list:user:'.$user->id;
    }

    private function listCacheVersionKey(User $user): string
    {
        return 'tasks:list:ver:user:'.$user->id;
    }

    private function listCacheVersion(User $user): int
    {
        return (int) Cache::get($this->listCacheVersionKey($user), 0);
    }

    private function taskCacheKey(User $user, Task $task): string
    {
        return 'tasks:item:'.$user->id.':'.$task->id;
    }
}
