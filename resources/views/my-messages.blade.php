@extends('layouts.app')

@section('title', 'My Messages')

@section('content')
@php
    $byStatus = $tickets->groupBy('status');
    $summary = [
        ['label' => 'Open', 'value' => ($byStatus['open'] ?? collect())->count(), 'class' => 'text-amber-700 bg-amber-50'],
        ['label' => 'In progress', 'value' => ($byStatus['accepted'] ?? collect())->count(), 'class' => 'text-blue-700 bg-blue-50'],
        ['label' => 'Done', 'value' => ($byStatus['done'] ?? collect())->count(), 'class' => 'text-emerald-700 bg-emerald-50'],
    ];
@endphp
<div class="page-narrow">
    <div class="page-head">
        <div>
            <h1 class="page-title">My messages</h1>
            <p class="page-subtitle">Urgent tickets your teammates assigned to you.</p>
        </div>
        @if($tickets->isNotEmpty())
            <div class="flex gap-2">
                @foreach($summary as $item)
                    <span class="inline-flex items-center gap-2 h-9 px-3 rounded-xl text-sm font-medium {{ $item['class'] }}">
                        <span class="font-semibold tabular-nums">{{ $item['value'] }}</span> {{ $item['label'] }}
                    </span>
                @endforeach
            </div>
        @endif
    </div>

    @if($tickets->isEmpty())
        <div class="card empty-state">
            <span class="icon-tile h-14 w-14 bg-brand-50 text-brand-700 mb-4">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z"/></svg>
            </span>
            <p class="font-semibold text-slate-800">Inbox zero</p>
            <p class="text-sm text-slate-500 mt-1">No tickets have been assigned to you yet.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($tickets as $ticket)
                <article class="card overflow-hidden {{ $ticket->status === 'open' ? 'ring-1 ring-amber-200' : '' }}">
                    <div class="card-body">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="avatar h-10 w-10 text-sm">{{ strtoupper(mb_substr($ticket->assignedBy->name ?? 'U', 0, 2)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-slate-900">{{ $ticket->assignedBy->name ?? 'Unknown' }}</p>
                                    <p class="text-xs text-slate-500" title="{{ $ticket->created_at->format('M j, Y \a\t g:i A') }}">
                                        {{ $ticket->created_at->diffForHumans() }} · {{ $ticket->created_at->format('M j, g:i A') }}
                                    </p>
                                </div>
                            </div>
                            <x-status-badge :status="$ticket->status" />
                        </div>

                        <p class="mt-4 text-[15px] leading-relaxed text-slate-700 whitespace-pre-wrap">{{ $ticket->description }}</p>

                        @if($ticket->status === 'done' && $ticket->note)
                            <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50/60 px-4 py-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Completion note</p>
                                <p class="mt-1 text-sm text-slate-700">{{ $ticket->note }}</p>
                            </div>
                        @endif
                    </div>

                    @if($ticket->status === 'open')
                        <div class="flex flex-wrap items-center justify-end gap-3 px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/60">
                            <form action="{{ route('tickets.reject', $ticket) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-secondary">Decline</button>
                            </form>
                            <form action="{{ route('tickets.accept', $ticket) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-success">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    Accept ticket
                                </button>
                            </form>
                        </div>
                    @elseif($ticket->status === 'accepted')
                        <form action="{{ route('tickets.markDone', $ticket) }}" method="POST" class="px-5 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/60 space-y-3">
                            @csrf
                            <label for="note-{{ $ticket->id }}" class="label !mb-0">Completion note</label>
                            <textarea name="note" id="note-{{ $ticket->id }}" rows="3" required class="input !min-h-[88px]"
                                      placeholder="What did you do? Any follow-ups?"></textarea>
                            <div class="flex justify-end">
                                <button type="submit" class="btn-primary">Mark as done</button>
                            </div>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
