@extends('layouts.app')

@section('title', $user->name . ' – Work Report')

@section('content')
@php
    $fmtDuration = function (array $d, bool $alwaysMinutes) {
        $parts = [];
        if ($d['days'] > 0) $parts[] = $d['days'] . ' ' . Str::plural('day', $d['days']);
        if ($d['hours'] > 0) $parts[] = $d['hours'] . ' ' . Str::plural('hour', $d['hours']);
        if ($alwaysMinutes ? ($d['minutes'] > 0 || count($parts) === 0) : ($d['minutes'] > 0 && $d['days'] === 0)) {
            $parts[] = $d['minutes'] . ' ' . Str::plural('min', $d['minutes']);
        }
        return count($parts) ? implode(', ', $parts) : '—';
    };
    $doneTickets = $tickets->where('status', 'done')->count();
    $completedProjects = $projects->where('status', 'Completed')->count();
@endphp
<div class="page max-w-5xl">
    <a href="{{ route('reports.user-work') }}" class="btn-ghost btn-sm -ml-3 mb-4 text-slate-500">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
        All work reports
    </a>

    {{-- Profile header --}}
    <div class="relative overflow-hidden rounded-2xl bg-brand-800 p-6 sm:p-8 text-white shadow-lg shadow-brand-900/20 mb-6">
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full bg-accent-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center gap-5">
            <span class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-xl font-bold ring-1 ring-white/20">
                {{ strtoupper(mb_substr($user->name, 0, 2)) }}
            </span>
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-semibold tracking-tight">{{ $user->name }}</h1>
                <p class="mt-1 flex items-center gap-1.5 text-sm text-brand-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    <span class="truncate">{{ $user->email }}</span>
                </p>
            </div>
            <dl class="grid grid-cols-2 gap-3 sm:w-72">
                <div class="rounded-xl bg-white/10 px-4 py-3 ring-1 ring-white/10">
                    <dt class="text-xs text-brand-100">Projects</dt>
                    <dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ $projects->count() }}</dd>
                    <dd class="text-xs text-brand-100">{{ $completedProjects }} completed</dd>
                </div>
                <div class="rounded-xl bg-white/10 px-4 py-3 ring-1 ring-white/10">
                    <dt class="text-xs text-brand-100">Tasks</dt>
                    <dd class="mt-0.5 text-2xl font-semibold tabular-nums">{{ $tickets->count() }}</dd>
                    <dd class="text-xs text-brand-100">{{ $doneTickets }} done</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        {{-- Projects --}}
        <section class="card overflow-hidden" aria-labelledby="projects-title">
            <div class="card-head">
                <div class="flex items-center gap-3">
                    <span class="icon-tile h-9 w-9 bg-brand-50 text-brand-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"/></svg>
                    </span>
                    <h2 id="projects-title" class="section-title">Projects</h2>
                </div>
                <span class="badge badge-neutral tabular-nums">{{ $projects->count() }}</span>
            </div>
            @if($projects->isEmpty())
                <div class="empty-state py-12">
                    <p class="text-sm text-slate-500">No projects assigned</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach($projects as $project)
                        @php $statusColor = \App\Models\Project::STATUS_COLORS[$project->status] ?? '#94A3B8'; @endphp
                        <li class="relative p-5 pl-6">
                            <span class="absolute left-0 top-5 bottom-5 w-1 rounded-r-full" style="background-color: {{ $statusColor }}" aria-hidden="true"></span>
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-semibold text-slate-900">{{ $project->name }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                        {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M j, Y') : '' }}
                                        – {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M j, Y') : '' }}
                                    </p>
                                </div>
                                <x-status-badge :status="$project->status" />
                            </div>
                            <span class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                {{ $fmtDuration($projectDurations[$project->id] ?? ['days' => 0, 'hours' => 0, 'minutes' => 0], false) }}
                            </span>
                            @if($project->description)
                                <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $project->description }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Tasks (tickets) --}}
        <section class="card overflow-hidden" aria-labelledby="tasks-title">
            <div class="card-head">
                <div class="flex items-center gap-3">
                    <span class="icon-tile h-9 w-9 bg-rose-50 text-rose-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z"/></svg>
                    </span>
                    <h2 id="tasks-title" class="section-title">Tasks (tickets)</h2>
                </div>
                <span class="badge badge-neutral tabular-nums">{{ $tickets->count() }}</span>
            </div>
            @if($tickets->isEmpty())
                <div class="empty-state py-12">
                    <p class="text-sm text-slate-500">No tasks assigned</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach($tickets as $ticket)
                        <li class="p-5">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                @if($ticket->assignedBy)
                                    <p class="text-xs text-slate-500">
                                        From <span class="font-medium text-slate-700">{{ $ticket->assignedBy->name }}</span>
                                        @if($ticket->created_at)
                                            · {{ \Carbon\Carbon::parse($ticket->created_at)->format('M j, Y H:i') }}
                                        @endif
                                    </p>
                                @endif
                                <x-status-badge :status="$ticket->status" class="ml-auto" />
                            </div>
                            <p class="text-sm text-slate-800 mt-2 font-medium leading-snug">{{ $ticket->description }}</p>
                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2 py-1 font-medium text-slate-600">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                    {{ $fmtDuration($ticketDurations[$ticket->id] ?? ['days' => 0, 'hours' => 0, 'minutes' => 0], true) }}
                                </span>
                                @if($ticket->done_at)
                                    <span class="tabular-nums">Done {{ \Carbon\Carbon::parse($ticket->done_at)->format('M j, Y H:i') }}</span>
                                @endif
                            </div>
                            @if($ticket->note)
                                <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-2.5">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Note</p>
                                    <p class="text-sm text-slate-700 mt-0.5">{{ $ticket->note }}</p>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection
