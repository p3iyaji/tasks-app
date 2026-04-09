@extends('layouts.app')

@section('title', 'New task')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">New task</h1>
    <form method="POST" action="{{ route('tasks.store') }}" class="max-w-lg space-y-4">
        @csrf
        <div>
            <label for="title" class="mb-1 block text-sm font-medium">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="description" class="mb-1 block text-sm font-medium">Description</label>
            <textarea id="description" name="description" rows="4"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="due_at" class="mb-1 block text-sm font-medium">Due (optional)</label>
            <input id="due_at" name="due_at" type="datetime-local" value="{{ old('due_at') }}"
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            @error('due_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                Save
            </button>
            <a href="{{ route('tasks.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm hover:bg-zinc-50">Cancel</a>
        </div>
    </form>
@endsection
