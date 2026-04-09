@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold">Your tasks</h1>
        <a href="{{ route('tasks.create') }}" class="rounded-md bg-zinc-900 px-3 py-2 text-sm font-medium text-white hover:bg-zinc-800">
            New task
        </a>
    </div>
    @if ($tasks->isEmpty())
        <p class="text-zinc-600">No tasks yet. Create one to get started.</p>
    @else
        <ul class="divide-y divide-zinc-200 rounded-lg border border-zinc-200 bg-white">
            @foreach ($tasks as $task)
                <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <div>
                        <a href="{{ route('tasks.show', $task) }}" class="font-medium text-zinc-900 hover:underline">
                            {{ $task->title }}
                        </a>
                        <p class="text-xs text-zinc-500">
                            {{ $task->status === 'completed' ? 'Completed' : 'Pending' }}
                            @if ($task->due_at)
                                · Due {{ $task->due_at->format('M j, Y g:i A') }}
                            @endif
                        </p>
                    </div>
                    <div class="flex gap-2 text-sm">
                        <a href="{{ route('tasks.edit', $task) }}" class="text-zinc-600 hover:text-zinc-900">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    @endif
@endsection
