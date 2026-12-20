@props(['pendingUsers'])

@if($pendingUsers->isNotEmpty())
    <section class="mb-8 rounded-2xl border border-amber-200/80 bg-gradient-to-br from-amber-50 to-white p-4 sm:p-5" aria-labelledby="pending-title">
        <div class="mb-4 flex items-center gap-3">
            <span class="icon-tile h-9 w-9 bg-amber-500 text-white shadow-md shadow-amber-500/30">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
            </span>
            <div>
                <h2 id="pending-title" class="font-semibold text-slate-900">New account requests</h2>
                <p class="text-sm text-slate-600">{{ $pendingUsers->count() }} {{ Str::plural('person', $pendingUsers->count()) }} waiting — choose a role and approve.</p>
            </div>
        </div>
        <div class="space-y-3">
            @foreach($pendingUsers as $user)
                <x-users.pending-request-card :user="$user" />
            @endforeach
        </div>
    </section>
@endif
