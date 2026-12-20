@props(['users'])

<section aria-labelledby="all-users-title">
    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h2 id="all-users-title" class="text-lg font-semibold text-slate-900">All users</h2>
            <p class="text-sm text-slate-500">{{ $users->count() }} {{ Str::plural('member', $users->count()) }}</p>
        </div>
        @if($users->count() > 6)
            <label class="relative block w-full max-w-xs">
                <span class="sr-only">Search users</span>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                <input type="search" class="input pl-10" placeholder="Search name or email…"
                       oninput="const q=this.value.toLowerCase();document.querySelectorAll('[data-user-card]').forEach(c=>c.classList.toggle('hidden',!c.dataset.search.includes(q)))">
            </label>
        @endif
    </div>

    @if($users->isEmpty())
        <div class="card border-2 border-dashed border-slate-200 shadow-none empty-state">
            <span class="icon-tile h-14 w-14 bg-slate-100 text-slate-400 mb-4">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
            </span>
            <p class="font-semibold text-slate-800">No users found</p>
            <p class="text-sm text-slate-500 mt-1">Users will appear here once they register.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-4 lg:gap-5">
            @foreach($users as $user)
                <x-users.user-card :user="$user" />
            @endforeach
        </div>
    @endif
</section>
