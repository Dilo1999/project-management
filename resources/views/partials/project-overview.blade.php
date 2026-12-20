{{--
    Shared dashboard body for "Dashboard" (all projects) and "My Projects".
    Expects: $projects, $projectsGrouped, $chartDataByAssignee, $pageTitle, $pageSubtitle,
             $timelineTitle, $listTitle, $emptyTitle, $emptyText
--}}
@php

    $today = \Carbon\Carbon::today();
    $authUser = auth()->user();
    $statusCounts = collect(\App\Models\Project::STATUS_OPTIONS)->mapWithKeys(fn ($s) => [$s => $projects->where('status', $s)->count()]);
    $total = $projects->count();

    // Per-project schedule facts, derived from real start/end dates.
    $schedule = $projects->mapWithKeys(function ($p) use ($today) {
        $start = \Carbon\Carbon::parse($p->start_date)->startOfDay();
        $end = \Carbon\Carbon::parse($p->end_date)->startOfDay();
        $totalDays = max(1, intdiv($end->timestamp - $start->timestamp, 86400) + 1);
        $elapsed = intdiv($today->timestamp - $start->timestamp, 86400) + 1;
        $daysLeft = intdiv($end->timestamp - $today->timestamp, 86400);
        $done = $p->status === 'Completed';
        return [$p->id => [
            'start' => $start,
            'end' => $end,
            'pct' => $done ? 100 : (int) round(min(max($elapsed, 0), $totalDays) / $totalDays * 100),
            'daysLeft' => $daysLeft,
            'overdue' => !$done && $daysLeft < 0,
            'done' => $done,
            'notStarted' => $elapsed <= 0,
        ]];
    });

    $overdue = $projects->filter(fn ($p) => $schedule[$p->id]['overdue'])->sortBy(fn ($p) => $schedule[$p->id]['daysLeft']);
    $dueSoon = $projects->filter(fn ($p) => !$schedule[$p->id]['done'] && $schedule[$p->id]['daysLeft'] >= 0 && $schedule[$p->id]['daysLeft'] <= 7)
        ->sortBy(fn ($p) => $schedule[$p->id]['daysLeft']);
    $attention = $overdue->concat($dueSoon)->take(5);

    $kpis = [
        ['label' => 'Total projects', 'value' => $total, 'sub' => $statusCounts['New'] . ' not started yet', 'icon' => 'M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z', 'hero' => true],
        ['label' => 'In progress', 'value' => $statusCounts['On'], 'sub' => $statusCounts['Pause'] . ' paused', 'icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z', 'tone' => 'bg-blue-50 text-blue-600'],
        ['label' => 'Awaiting approval', 'value' => $statusCounts['Waiting For Approval'], 'sub' => $statusCounts['Ticked Task'] . ' on ticket tasks', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'tone' => 'bg-violet-50 text-violet-600'],
        ['label' => 'Completed', 'value' => $statusCounts['Completed'], 'sub' => ($total ? round($statusCounts['Completed'] / $total * 100) : 0) . '% of all projects', 'icon' => 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', 'tone' => 'bg-emerald-50 text-emerald-600'],
    ];

    $canManage = fn ($p) => $p->assigned_to === $authUser->name || $p->user_id === $authUser->id;
@endphp

<div class="page space-y-6 lg:space-y-8">
    {{-- Page head --}}
    <div class="page-head !mb-0">
        <div>
            <h1 class="page-title">{{ $pageTitle }}</h1>
            <p class="page-subtitle">{{ $pageSubtitle }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="#projects" class="btn-secondary">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
                View projects
            </a>
            <a href="{{ route('projects.add') }}" class="btn-primary sm:hidden">New project</a>
        </div>
    </div>

    {{-- KPI strip --}}
    <section class="grid grid-cols-1 min-[480px]:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5" aria-label="Key metrics">
        @foreach($kpis as $kpi)
            @if(!empty($kpi['hero']))
                <article class="relative overflow-hidden rounded-2xl bg-brand-800 p-5 sm:p-6 text-white shadow-lg shadow-brand-900/20">
                    <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full bg-accent-400/20 blur-2xl" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-4 -bottom-10 h-32 w-32 rounded-full border-[18px] border-white/[0.05]" aria-hidden="true"></div>
                    <div class="relative flex items-start justify-between">
                        <p class="text-sm font-medium text-brand-100">{{ $kpi['label'] }}</p>
                        <span class="icon-tile bg-white/10 text-white">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}"/></svg>
                        </span>
                    </div>
                    <p class="relative mt-3 text-4xl font-semibold tracking-tight tabular-nums">{{ $kpi['value'] }}</p>
                    <p class="relative mt-2 text-sm text-brand-100">{{ $kpi['sub'] }}</p>
                </article>
            @else
                <article class="card card-interactive p-5 sm:p-6">
                    <div class="flex items-start justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ $kpi['label'] }}</p>
                        <span class="icon-tile {{ $kpi['tone'] }}">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}"/></svg>
                        </span>
                    </div>
                    <p class="mt-3 text-4xl font-semibold tracking-tight text-slate-900 tabular-nums">{{ $kpi['value'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $kpi['sub'] }}</p>
                </article>
            @endif
        @endforeach
    </section>

    {{-- Status breakdown + needs attention --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-4 lg:gap-5">
        <div class="card card-body xl:col-span-2">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="section-title">Status breakdown</h2>
                    <p class="text-sm text-slate-500 mt-0.5">How {{ $total }} {{ Str::plural('project', $total) }} are distributed right now</p>
                </div>
            </div>

            @if($total > 0)
                <div class="mt-6 flex h-3 w-full overflow-hidden rounded-full bg-slate-100" role="img"
                     aria-label="@foreach($statusCounts as $s => $c){{ $s }}: {{ $c }}{{ !$loop->last ? ', ' : '' }}@endforeach">
                    @foreach($statusCounts as $s => $c)
                        @if($c > 0)
                            <div class="h-full first:rounded-l-full last:rounded-r-full border-r-2 border-white last:border-r-0"
                                 style="width: {{ $c / $total * 100 }}%; background-color: {{ \App\Models\Project::STATUS_COLORS[$s] }}"
                                 title="{{ $s }}: {{ $c }}"></div>
                        @endif
                    @endforeach
                </div>
            @endif

            <dl class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($statusCounts as $s => $c)
                    <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/60 px-3.5 py-3">
                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ \App\Models\Project::STATUS_COLORS[$s] }}"></span>
                        <dt class="min-w-0 flex-1 truncate text-sm text-slate-600" title="{{ $s }}">{{ $s }}</dt>
                        <dd class="text-sm font-semibold text-slate-900 tabular-nums">{{ $c }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="card card-body flex flex-col">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="section-title">Needs attention</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Overdue or due within 7 days</p>
                </div>
                @if($overdue->count())
                    <span class="badge badge-danger tabular-nums">{{ $overdue->count() }} overdue</span>
                @endif
            </div>

            @if($attention->isEmpty())
                <div class="flex flex-1 flex-col items-center justify-center text-center py-8">
                    <span class="icon-tile h-12 w-12 bg-emerald-50 text-emerald-600 mb-3">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </span>
                    <p class="font-medium text-slate-800">All on track</p>
                    <p class="text-sm text-slate-500 mt-0.5">No deadlines in the next 7 days.</p>
                </div>
            @else
                <ul class="mt-4 -mx-2 divide-y divide-slate-100">
                    @foreach($attention as $p)
                        @php $s = $schedule[$p->id]; @endphp
                        <li class="flex items-center gap-3 px-2 py-3">
                            <span class="icon-tile h-9 w-9 {{ $s['overdue'] ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600' }}">
                                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    @if($s['overdue'])
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                    @endif
                                </svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $p->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $p->assigned_to }} · due {{ $s['end']->format('M j') }}</p>
                            </div>
                            <span class="shrink-0 text-xs font-semibold tabular-nums {{ $s['overdue'] ? 'text-red-600' : 'text-amber-700' }}">
                                @if($s['overdue'])
                                    {{ abs($s['daysLeft']) }}d late
                                @elseif($s['daysLeft'] === 0)
                                    Today
                                @else
                                    {{ $s['daysLeft'] }}d left
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    {{-- Timeline --}}
    <section class="space-y-4" aria-labelledby="timeline-title">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 id="timeline-title" class="text-lg font-semibold text-slate-900">{{ $timelineTitle }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">Gantt view — bar colours follow each project's status history</p>
            </div>
            <div id="gantt-status-legend" class="flex flex-wrap gap-x-4 gap-y-2">
                @foreach(\App\Models\Project::STATUS_COLORS as $status => $color)
                    <div class="flex items-center gap-1.5">
                        <div class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $color }}"></div>
                        <span class="text-xs font-medium text-slate-600 whitespace-nowrap">{{ $status }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        @forelse($chartDataByAssignee ?? [] as $assignedTo => $chartData)
            <div class="card overflow-hidden">
                <div class="card-head">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="avatar h-9 w-9 text-xs">{{ strtoupper(mb_substr($assignedTo, 0, 2)) }}</span>
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-slate-900">{{ $assignedTo }}</h3>
                            <p class="text-xs text-slate-500">{{ ($projectsGrouped[$assignedTo] ?? collect())->count() }} {{ Str::plural('project', ($projectsGrouped[$assignedTo] ?? collect())->count()) }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-secondary btn-sm export-gantt-pdf"
                            data-target-id="gantt-chart-{{ Str::slug($assignedTo) }}"
                            data-title="{{ $assignedTo }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        <span>Export PDF</span>
                    </button>
                </div>
                <div class="w-full overflow-x-auto scrollbar-thin gantt-export-wrap px-2 pt-2 pb-1">
                    <div id="gantt-chart-{{ Str::slug($assignedTo) }}" class="min-h-[120px] gantt-chart-container" data-chart="{{ base64_encode(json_encode($chartData)) }}"></div>
                </div>
            </div>
        @empty
            <div class="card empty-state">
                <span class="icon-tile h-12 w-12 bg-slate-100 text-slate-400 mb-3">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                </span>
                <p class="font-medium text-slate-800">No timeline yet</p>
                <p class="text-sm text-slate-500 mt-0.5">The Gantt chart appears once projects are added.</p>
            </div>
        @endforelse
    </section>

    {{-- Projects --}}
    <section id="projects" class="space-y-4 scroll-mt-24" aria-labelledby="projects-title">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h2 id="projects-title" class="text-lg font-semibold text-slate-900">
                    {{ $listTitle }}
                    @if($total)
                        <span class="ml-1.5 align-middle badge badge-neutral tabular-nums">{{ $total }}</span>
                    @endif
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">Search, filter and update status inline</p>
            </div>
            @if($total)
                <label class="relative block w-full lg:w-72">
                    <span class="sr-only">Search projects</span>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="search" class="input pl-10" placeholder="Search by project or person…" data-project-search>
                </label>
            @endif
        </div>

        @if($total)
            <div class="flex gap-2 overflow-x-auto scrollbar-thin pb-1 -mx-1 px-1" role="group" aria-label="Filter by status">
                <button type="button" class="chip" aria-pressed="true" data-status-filter="">
                    All <span class="tabular-nums opacity-70">{{ $total }}</span>
                </button>
                @foreach($statusCounts as $s => $c)
                    @continue($c === 0)
                    <button type="button" class="chip" aria-pressed="false" data-status-filter="{{ $s }}">
                        <span class="h-2 w-2 rounded-full" style="background-color: {{ \App\Models\Project::STATUS_COLORS[$s] }}"></span>
                        {{ $s }} <span class="tabular-nums opacity-70">{{ $c }}</span>
                    </button>
                @endforeach
            </div>
        @endif

        @if($projects->isEmpty())
            <div class="card border-dashed border-2 border-slate-200 shadow-none empty-state">
                <span class="icon-tile h-14 w-14 bg-brand-50 text-brand-700 mb-4">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10.5v6m3-3H9m4.06-7.19-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"/></svg>
                </span>
                <p class="font-semibold text-slate-800">{{ $emptyTitle }}</p>
                <p class="text-sm text-slate-500 mt-1 max-w-sm">{{ $emptyText }}</p>
                <a href="{{ route('projects.add') }}" class="btn-primary mt-5">Create a project</a>
            </div>
        @else
            <div class="space-y-8" data-project-groups>
                @foreach($projectsGrouped ?? $projects->groupBy('assigned_to') as $assignedTo => $groupedProjects)
                    <div data-project-group>
                        <div class="mb-3 flex items-center gap-3">
                            <h3 class="eyebrow">{{ $assignedTo }}</h3>
                            <div class="h-px flex-1 bg-slate-200/80"></div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-4 lg:gap-5">
                            @foreach($groupedProjects as $project)
                                @php $s = $schedule[$project->id]; $color = \App\Models\Project::STATUS_COLORS[$project->status] ?? '#94A3B8'; @endphp
                                <article class="card card-interactive relative flex flex-col overflow-hidden"
                                         data-project-card
                                         data-status="{{ $project->status }}"
                                         data-search="{{ Str::lower($project->name.' '.$project->assigned_to.' '.$project->description) }}">
                                    <div class="absolute inset-y-0 left-0 w-1" style="background-color: {{ $color }}" aria-hidden="true"></div>

                                    <div class="flex flex-1 flex-col gap-4 p-5 pl-6">
                                        <div class="flex items-start justify-between gap-3">
                                            <x-status-badge :status="$project->status" />
                                            @if($canManage($project))
                                                <a href="{{ route('projects.edit', $project) }}" class="btn-ghost btn-sm -mr-2 -mt-1 text-slate-500"
                                                   aria-label="Edit {{ $project->name }}">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                                    Edit
                                                </a>
                                            @endif
                                        </div>

                                        <div class="min-w-0">
                                            <h4 class="text-[15px] font-semibold leading-snug text-slate-900">{{ $project->name }}</h4>
                                            @if($project->description)
                                                <p class="mt-1.5 text-sm leading-relaxed text-slate-500 line-clamp-2">{{ $project->description }}</p>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[13px] text-slate-500">
                                            <span class="inline-flex items-center gap-2">
                                                <span class="avatar h-6 w-6 text-[10px]">{{ strtoupper(mb_substr($project->assigned_to, 0, 2)) }}</span>
                                                {{ $project->assigned_to }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 tabular-nums">
                                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                                                {{ $s['start']->format('M j') }} – {{ $s['end']->format('M j, Y') }}
                                            </span>
                                        </div>

                                        {{-- Schedule progress (time elapsed between start and end date) --}}
                                        <div class="mt-auto">
                                            <div class="mb-1.5 flex items-center justify-between text-xs">
                                                <span class="font-medium text-slate-500">Timeline</span>
                                                <span class="font-semibold tabular-nums {{ $s['overdue'] ? 'text-red-600' : ($s['done'] ? 'text-emerald-600' : 'text-slate-700') }}">
                                                    @if($s['done'])
                                                        Completed
                                                    @elseif($s['overdue'])
                                                        {{ abs($s['daysLeft']) }} {{ Str::plural('day', abs($s['daysLeft'])) }} overdue
                                                    @elseif($s['notStarted'])
                                                        Starts {{ $s['start']->format('M j') }}
                                                    @elseif($s['daysLeft'] === 0)
                                                        Due today
                                                    @else
                                                        {{ $s['daysLeft'] }} {{ Str::plural('day', $s['daysLeft']) }} left
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full {{ $s['overdue'] ? 'bg-red-500' : '' }}"
                                                     style="width: {{ $s['pct'] }}%; @unless($s['overdue']) background-color: {{ $color }}; @endunless"></div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($canManage($project))
                                        <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-3 pl-6">
                                            <form action="{{ route('projects.updateStatus', $project) }}" method="POST" class="status-form flex items-center gap-3">
                                                @csrf
                                                @method('PATCH')
                                                <label for="status-{{ $project->id }}" class="shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-400">Status</label>
                                                <select id="status-{{ $project->id }}" name="status" class="input input-sm status-select">
                                                    @foreach(\App\Models\Project::STATUS_OPTIONS as $opt)
                                                        <option value="{{ $opt }}" {{ $project->status === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card empty-state hidden" data-project-empty>
                <span class="icon-tile h-12 w-12 bg-slate-100 text-slate-400 mb-3">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </span>
                <p class="font-medium text-slate-800">No projects match</p>
                <p class="text-sm text-slate-500 mt-0.5">Try a different search or status filter.</p>
            </div>
        @endif
    </section>
</div>

@include('partials.project-overview-scripts')
