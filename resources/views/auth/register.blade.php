@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Register</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="mb-1 block text-sm font-medium">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="email" class="mb-1 block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium">Password</label>
            <input id="password" name="password" type="password" required
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                class="w-full rounded-md border border-zinc-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
            Create account
        </button>
    </form>
    <p class="mt-6 text-sm text-zinc-600">
        Already registered?
        <a href="{{ route('login') }}" class="font-medium text-zinc-900 underline">Log in</a>
    </p>
@endsection
