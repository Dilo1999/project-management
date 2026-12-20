@extends('layouts.guest')

@section('title', 'Create account')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Create your account</h1>
    <p class="mt-1.5 text-sm text-slate-500">An administrator will review and approve your request.</p>

    @if ($errors->any())
        <div class="alert alert-error mt-6" role="alert">
            <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.attempt') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="name" class="label">Full name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" autocomplete="name" required autofocus
                   class="input" placeholder="Your name">
        </div>
        <div>
            <label for="email" class="label">Work email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" required
                   class="input" placeholder="you@company.com">
        </div>
        <div class="grid grid-cols-1 gap-5">
            <div>
                <label for="password" class="label">Password</label>
                <input type="password" name="password" id="password" autocomplete="new-password" required class="input">
                <p class="hint">At least 8 characters</p>
            </div>
            <div>
                <label for="password_confirmation" class="label">Confirm password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" required class="input">
            </div>
        </div>
        <button type="submit" class="btn-primary btn-lg w-full">Create account</button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:text-brand-600 hover:underline">Sign in</a>
    </p>
@endsection
