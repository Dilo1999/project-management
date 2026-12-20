@extends('layouts.guest')

@section('title', 'Account pending approval')

@section('content')
    <div class="text-center lg:text-left">
        <span class="icon-tile h-14 w-14 rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
        </span>
        <h1 class="mt-6 text-2xl font-semibold tracking-tight text-slate-900">You're on the list</h1>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">
            Your account has been created. An administrator must approve your request before you can sign in — you'll be able to log in as soon as it's approved.
        </p>

        <ol class="mt-8 space-y-4 text-left text-sm">
            <li class="flex items-center gap-3">
                <span class="icon-tile h-8 w-8 rounded-full bg-emerald-500 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                </span>
                <span class="font-medium text-slate-800">Account requested</span>
            </li>
            <li class="flex items-center gap-3">
                <span class="icon-tile h-8 w-8 rounded-full bg-amber-100 text-amber-700 text-xs font-bold ring-4 ring-amber-50">2</span>
                <span class="font-medium text-slate-800">Admin review <span class="font-normal text-slate-500">— in progress</span></span>
            </li>
            <li class="flex items-center gap-3">
                <span class="icon-tile h-8 w-8 rounded-full bg-slate-100 text-slate-500 text-xs font-bold">3</span>
                <span class="text-slate-500">Sign in and start working</span>
            </li>
        </ol>

        <a href="{{ route('login') }}" class="btn-secondary mt-10 w-full">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Back to sign in
        </a>
    </div>
@endsection
