@php
    $authUser = auth()->user();
    $isNormal = in_array($authUser?->role, ['normal', 'user'], true);
    $roleLabel = match ($authUser?->role) {
        'super_admin' => 'Super Admin',
        'developer' => 'Developer',
        'designer' => 'Designer',
        default => 'Member',
    };

    $icons = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z',
        'projects' => 'M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z',
        'add' => 'M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'messages' => 'M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z',
        'ticket' => 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z',
        'chat' => 'M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155',
        'users' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        'report' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
    ];

    $sections = [
        'Workspace' => array_values(array_filter([
            $isNormal ? null : ['route' => 'home', 'match' => 'home', 'label' => 'Dashboard', 'icon' => 'dashboard'],
            $isNormal ? null : ['route' => 'projects.my', 'match' => 'projects.my', 'label' => 'My Projects', 'icon' => 'projects'],
            $isNormal ? null : ['route' => 'projects.add', 'match' => 'projects.add', 'label' => 'Add Project', 'icon' => 'add'],
            $isNormal ? null : ['route' => 'my-messages', 'match' => 'my-messages', 'label' => 'My Messages', 'icon' => 'messages', 'count' => $openTicketCount ?? 0],
        ])),
        'Collaborate' => [
            ['route' => 'book-ticket', 'match' => 'book-ticket', 'label' => 'Book Ticket', 'icon' => 'ticket'],
            ['route' => 'chat.index', 'match' => 'chat.*', 'label' => 'Chat', 'icon' => 'chat', 'tag' => 'Soon'],
        ],
        'Admin' => $authUser?->isSuperAdmin() ? [
            ['route' => 'users.index', 'match' => 'users.*', 'label' => 'User Management', 'icon' => 'users'],
            ['route' => 'reports.user-work', 'match' => 'reports.*', 'label' => 'Work Reports', 'icon' => 'report'],
        ] : [],
    ];
@endphp

{{-- Mobile overlay backdrop --}}
<div class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-200 lg:hidden"
     data-sidebar-backdrop></div>

<aside class="fixed inset-y-0 left-0 z-40 flex w-72 shrink-0 flex-col bg-brand-950 text-slate-200 -translate-x-full transition-transform duration-200 ease-out
              lg:static lg:w-64 lg:translate-x-0"
       data-sidebar aria-label="Primary navigation">
    {{-- subtle brand glow --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-[radial-gradient(120%_60%_at_0%_0%,rgba(32,184,160,0.16),transparent_60%)]" aria-hidden="true"></div>

    {{-- Brand --}}
    <div class="relative flex items-center justify-between gap-3 px-5 h-[72px] shrink-0">
        <a href="{{ $isNormal ? route('book-ticket') : route('home') }}" class="flex items-center gap-3 min-w-0 rounded-xl">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white shadow-lg shadow-black/20">
                <img src="{{ asset('images/favicon/fav.png') }}" alt="" class="h-8 w-8 object-contain">
            </span>
            <span class="min-w-0 leading-tight">
                <span class="block font-serif text-[17px] font-semibold tracking-[0.28em] text-white">LITUS</span>
                <span class="block text-[11px] font-medium uppercase tracking-[0.12em] text-slate-400">Project Management</span>
            </span>
        </a>
        <button type="button" class="icon-btn h-9 w-9 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden"
                aria-label="Close navigation menu" data-sidebar-close>
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="relative flex-1 overflow-y-auto px-3 pb-4 pt-2 space-y-6 scrollbar-thin">
        @foreach($sections as $sectionLabel => $items)
            @continue(empty($items))
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-500">{{ $sectionLabel }}</p>
                <div class="space-y-1">
                    @foreach($items as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}" class="nav-link" @if($active) aria-current="page" @endif>
                            <svg fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$item['icon']] }}"/>
                            </svg>
                            <span class="truncate">{{ $item['label'] }}</span>
                            @if(!empty($item['count']))
                                <span class="ml-auto min-w-[22px] h-[22px] px-1.5 inline-flex items-center justify-center rounded-full bg-accent-500 text-[11px] font-bold text-white tabular-nums">
                                    {{ $item['count'] > 99 ? '99+' : $item['count'] }}
                                </span>
                            @elseif(!empty($item['tag']))
                                <span class="ml-auto rounded-md bg-white/10 px-1.5 py-0.5 text-[11px] font-semibold text-slate-300">{{ $item['tag'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    {{-- Profile + logout --}}
    <div class="relative shrink-0 p-3 border-t border-white/[0.06]">
        <div class="flex items-center gap-3 rounded-xl bg-white/[0.05] p-2.5">
            <span class="avatar h-9 w-9 text-xs">{{ strtoupper(mb_substr($authUser->name ?? 'U', 0, 2)) }}</span>
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-sm font-semibold text-white">{{ $authUser->name ?? 'User' }}</p>
                <p class="truncate text-xs text-slate-400">{{ $roleLabel }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="icon-btn h-9 w-9 text-slate-400 hover:bg-red-500/15 hover:text-red-300"
                        aria-label="Log out" title="Log out">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
