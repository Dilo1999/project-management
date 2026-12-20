@extends('layouts.app')

@section('title', 'Work Reports')

@section('content')
@php
    $totalProjects = collect($counts)->sum('projects');
    $totalTickets = collect($counts)->sum('tickets');
    $maxLoad = max(1, collect($counts)->map(fn ($c) => ($c['projects'] ?? 0) + ($c['tickets'] ?? 0))->max() ?? 1);
@endphp
<div class="page">
    <div class="page-head">
        <div>
            <h1 class="page-title">Work reports</h1>
            <p class="page-subtitle">Workload per teammate — open a person to see their projects and tickets.</p>
        </div>
        <div class="flex gap-2 text-sm">
            <span class="inline-flex items-center gap-2 h-9 px-3 rounded-xl bg-white border border-slate-200 font-medium text-slate-600"><span class="font-semibold text-slate-900 tabular-nums">{{ $users->count() }}</span> people</span>
            <span class="inline-flex items-center gap-2 h-9 px-3 rounded-xl bg-white border border-slate-200 font-medium text-slate-600"><span class="font-semibold text-slate-900 tabular-nums">{{ $totalProjects }}</span> projects</span>
            <span class="inline-flex items-center gap-2 h-9 px-3 rounded-xl bg-white border border-slate-200 font-medium text-slate-600"><span class="font-semibold text-slate-900 tabular-nums">{{ $totalTickets }}</span> tasks</span>
        </div>
    </div>

    @if($users->isEmpty())
        <div class="card empty-state">
            <p class="font-semibold text-slate-800">No approved users yet</p>
            <p class="text-sm text-slate-500 mt-1">Reports appear once accounts are approved.</p>
        </div>
    @else
        <div class="card overflow-hidden">
            <div class="hidden md:grid grid-cols-[minmax(0,2fr)_minmax(0,1.4fr)_96px_96px_32px] items-center gap-4 px-6 py-3 border-b border-slate-100 bg-slate-50/70">
                <span class="eyebrow">Team member</span>
                <span class="eyebrow">Workload</span>
                <span class="eyebrow text-right">Projects</span>
                <span class="eyebrow text-right">Tasks</span>
                <span></span>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach($users as $u)
                    @php
                        $projectCount = $counts[$u->id]['projects'] ?? 0;
                        $ticketCount = $counts[$u->id]['tickets'] ?? 0;
                        $load = $projectCount + $ticketCount;
                    @endphp
                    <li>
                        <a href="{{ route('reports.user-work.show', $u) }}"
                           class="group grid grid-cols-[minmax(0,1fr)_auto] md:grid-cols-[minmax(0,2fr)_minmax(0,1.4fr)_96px_96px_32px] items-center gap-x-4 gap-y-3 px-5 md:px-6 py-4 transition-colors hover:bg-slate-50 focus-visible:bg-slate-50">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="avatar h-10 w-10 text-sm">{{ strtoupper(mb_substr($u->name, 0, 2)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900 group-hover:text-brand-700 transition-colors">{{ $u->name }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ $u->email }}</p>
                                </div>
                            </div>
                            <svg class="h-5 w-5 text-slate-300 group-hover:text-brand-600 md:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                            <div class="col-span-2 md:col-span-1 flex items-center gap-3">
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $load }} items">
                                    <div class="flex h-full" style="width: {{ $load / $maxLoad * 100 }}%">
                                        @if($load > 0)
                                            <div class="h-full bg-brand-700" style="width: {{ $projectCount / $load * 100 }}%"></div>
                                            <div class="h-full bg-accent-400" style="width: {{ $ticketCount / $load * 100 }}%"></div>
                                        @endif
                                    </div>
                                </div>
                                <span class="md:hidden text-xs text-slate-500 tabular-nums whitespace-nowrap">{{ $projectCount }} {{ Str::plural('project', $projectCount) }} · {{ $ticketCount }} {{ Str::plural('task', $ticketCount) }}</span>
                            </div>
                            <span class="hidden md:block text-right font-semibold text-slate-800 tabular-nums">{{ $projectCount }}</span>
                            <span class="hidden md:block text-right font-semibold text-slate-800 tabular-nums">{{ $ticketCount }}</span>
                            <svg class="hidden md:block h-5 w-5 justify-self-end text-slate-300 group-hover:text-brand-600 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="flex items-center gap-4 px-6 py-3 border-t border-slate-100 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-brand-700"></span>Projects</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-accent-400"></span>Tasks (tickets)</span>
            </div>
        </div>
    @endif
</div>
@endsection
