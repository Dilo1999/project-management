@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h1>
    <p class="mt-1.5 text-sm text-slate-500">Sign in to continue to your workspace.</p>

    <div class="mt-8 space-y-3">
        @if (session('idle_message'))
            <div class="alert alert-warning" role="status">
                <svg class="h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <p>{{ session('idle_message') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <p>{{ $errors->first() }}</p>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-5">
        @csrf
        <div>
            <label for="email" class="label">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="you@company.com"
                       autocomplete="email" required autofocus class="input pl-11">
            </div>
        </div>

        <div>
            <label for="password" class="label">Password</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                <input type="password" name="password" id="password" placeholder="••••••••"
                       autocomplete="current-password" required class="input pl-11 pr-11">
                <button type="button" class="absolute right-1.5 top-1/2 -translate-y-1/2 icon-btn h-8 w-8 text-slate-400"
                        aria-label="Show password" aria-pressed="false"
                        onclick="const i=document.getElementById('password');const s=i.type==='password';i.type=s?'text':'password';this.setAttribute('aria-pressed',s);this.setAttribute('aria-label',s?'Hide password':'Show password')">
                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-primary btn-lg w-full">Sign in</button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        New to the team?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:text-brand-600 hover:underline">Request an account</a>
    </p>
@endsection
