<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('components.favicon')
    <title>@yield('title', 'Dashboard') – {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">
    @php
        $openTicketCount = auth()->check()
            ? \App\Models\Ticket::where('assigned_to_user_id', auth()->id())->whereNotIn('status', ['done', 'rejected'])->count()
            : 0;
    @endphp
    <div class="flex h-full">
        @include('components.nav')

        <div class="flex flex-1 min-w-0 flex-col h-full">
            @include('components.header')

            <main id="main" class="flex-1 min-h-0 overflow-y-auto scrollbar-thin">
                @if(session('success') || session('error'))
                    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 pt-6 -mb-2 space-y-3" data-flash>
                        @if(session('success'))
                            <div class="alert alert-success" role="status">
                                <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                <p class="flex-1 font-medium">{{ session('success') }}</p>
                                <button type="button" class="-m-1 p-1 rounded-lg text-emerald-700/70 hover:text-emerald-900" aria-label="Dismiss" data-dismiss>
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-error" role="alert">
                                <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                                <p class="flex-1 font-medium">{{ session('error') }}</p>
                                <button type="button" class="-m-1 p-1 rounded-lg text-red-700/70 hover:text-red-900" aria-label="Dismiss" data-dismiss>
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
