@extends('layouts.app')

@section('title', 'Chat')

@section('content')
<div class="page">
    <div class="card relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60%_80%_at_50%_0%,rgba(32,184,160,0.10),transparent_70%)]" aria-hidden="true"></div>
        <div class="relative empty-state py-20">
            <span class="icon-tile h-16 w-16 rounded-2xl bg-brand-800 text-white shadow-lg shadow-brand-900/25 mb-6">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155"/></svg>
            </span>
            <span class="badge badge-accent mb-3">Coming soon</span>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Team chat is on its way</h1>
            <p class="mt-2 max-w-md text-slate-500">Real-time conversations with your team, right next to your projects. In the meantime, use tickets for urgent requests.</p>
            <a href="{{ route('book-ticket') }}" class="btn-primary mt-6">Book a ticket</a>
        </div>
    </div>
</div>
@endsection
