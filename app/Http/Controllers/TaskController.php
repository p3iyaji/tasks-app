<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        private readonly TaskService $tasks,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Task::class);

        $taskList = $this->tasks->listForUser(request()->user());

        return view('tasks.index', ['tasks' => $taskList]);
    }

    public function create(): View
    {
        $this->authorize('create', Task::class);

        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'due_at' => ['nullable', 'date'],
        ]);

        $dueRaw = $validated['due_at'] ?? null;
        $dueAt = $dueRaw ? new \DateTimeImmutable($dueRaw) : null;

        $this->tasks->create(
            $request->user(),
            $validated['title'],
            $validated['description'] ?? null,
            $dueAt,
        );

        return redirect()->route('tasks.index')->with('status', 'Task created.');
    }

    public function show(Task $task): View
    {
        $this->authorize('view', $task);

        $task = $this->tasks->findCached(request()->user(), $task) ?? $task;

        return view('tasks.show', ['task' => $task]);
    }

    public function edit(Task $task): View
    {
        $this->authorize('update', $task);

        return view('tasks.edit', ['task' => $task]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:pending,completed'],
            'due_at' => ['nullable', 'date'],
        ]);

        if (empty($validated['due_at'])) {
            $validated['due_at'] = null;
        }

        $this->tasks->update($request->user(), $task, $validated);

        return redirect()->route('tasks.index')->with('status', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->tasks->delete(request()->user(), $task);

        return redirect()->route('tasks.index')->with('status', 'Task deleted.');
    }
}
