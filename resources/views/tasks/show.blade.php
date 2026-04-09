@extends('layouts.app')

@section('title', $task->title)

@section('content')
    <div class="mb-4">
        <a href="{{ route('tasks.index') }}" class="text-sm text-zinc-600 hover:text-zinc-900">← Back to tasks</a>
    </div>
    <article class="rounded-lg border border-zinc-200 bg-white p-6">
        <h1 class="text-2xl font-semibold">{{ $task->title }}</h1>
        <p class="mt-2 text-sm text-zinc-500">
            {{ $task->status === 'completed' ? 'Completed' : 'Pending' }}
            @if ($task->due_at)
                · Due {{ $task->due_at->format('M j, Y g:i A') }}
            @endif
        </p>
        @if ($task->description)
            <div class="prose prose-sm mt-4 max-w-none text-zinc-700">
                {{ $task->description }}
            </div>
        @endif
        <div class="mt-6 flex gap-3">
            <a href="{{ route('tasks.edit', $task) }}" class="rounded-md bg-zinc-900 px-3 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                Edit
            </a>
        </div>
    </article>
@endsection
