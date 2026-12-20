@php
    $authUser = auth()->user();
    $isNormal = in_array($authUser?->role, ['normal', 'user'], true);
    $openTicketCount = $openTicketCount ?? 0;
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

<header class="sticky top-0 z-20 shrink-0 h-16 lg:h-[72px] border-b border-slate-200/70 bg-white/80 backdrop-blur-xl">
    <div class="flex h-full items-center gap-3 px-4 sm:px-6 lg:px-8">
        {{-- Mobile menu toggle --}}
        <button type="button" class="icon-btn -ml-2 lg:hidden" aria-label="Open navigation menu" aria-expanded="false" data-sidebar-toggle>
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>

        {{-- Mobile brand --}}
        <a href="{{ $isNormal ? route('book-ticket') : route('home') }}" class="lg:hidden shrink-0">
            <img src="{{ asset('images/logo/Logo---H.jpg.jpeg') }}" alt="LITUS Project Management Tool" class="h-9 w-auto object-contain">
        </a>

        {{-- Greeting / context (desktop) --}}
        <div class="hidden lg:block min-w-0">
            <p class="text-sm text-slate-500">{{ $greeting }},</p>
            <p class="truncate text-[15px] font-semibold text-slate-900 -mt-0.5">{{ $authUser->name ?? 'there' }}</p>
        </div>

        <div class="flex-1"></div>

        {{-- Today --}}
        <div class="hidden md:inline-flex items-center gap-2 h-10 px-3.5 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-600">
            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
            <span class="tabular-nums">{{ now()->format('D, M j, Y') }}</span>
        </div>

        @unless($isNormal)
            <a href="{{ route('projects.add') }}" class="btn-primary hidden sm:inline-flex">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                New project
            </a>

            <a href="{{ route('my-messages') }}"
               class="icon-btn border border-slate-200 bg-white {{ request()->routeIs('my-messages') ? 'text-brand-800 border-brand-200 bg-brand-50' : '' }}"
               aria-label="My messages{{ $openTicketCount ? ', '.$openTicketCount.' open' : '' }}" title="My messages">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                @if($openTicketCount > 0)
                    <span class="absolute -top-1 -right-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-red-500 px-1 text-[11px] font-bold text-white ring-2 ring-white tabular-nums">
                        {{ $openTicketCount > 99 ? '99+' : $openTicketCount }}
                    </span>
                @endif
            </a>
        @endunless

        <span class="avatar h-10 w-10 text-sm" title="{{ $authUser->name ?? 'User' }}">{{ strtoupper(mb_substr($authUser->name ?? 'U', 0, 2)) }}</span>
    </div>
</header>
