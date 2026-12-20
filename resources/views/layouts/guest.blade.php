<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('components.favicon')
    <title>@yield('title') – {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-white">
    <div class="grid min-h-full lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)]">
        {{-- Brand panel --}}
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-brand-950 p-12 text-white">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(80%_60%_at_100%_0%,rgba(32,184,160,0.22),transparent_60%),radial-gradient(70%_60%_at_0%_100%,rgba(52,81,181,0.45),transparent_60%)]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:linear-gradient(rgba(255,255,255,.6)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.6)_1px,transparent_1px)] [background-size:48px_48px]" aria-hidden="true"></div>

            <div class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white shadow-lg shadow-black/20">
                    <img src="{{ asset('images/favicon/fav.png') }}" alt="" class="h-9 w-9 object-contain">
                </span>
                <span class="leading-tight">
                    <span class="block font-serif text-lg font-semibold tracking-[0.3em]">LITUS</span>
                    <span class="block text-[11px] font-medium uppercase tracking-[0.14em] text-slate-400">Project Management</span>
                </span>
            </div>

            <div class="relative max-w-md">
                <h2 class="text-4xl font-semibold leading-tight tracking-tight">Plan, track and deliver every project — together.</h2>
                <p class="mt-4 text-base leading-relaxed text-slate-300">Timelines, status history, urgent tickets and team workload, all in one calm workspace.</p>

                {{-- Decorative mini timeline --}}
                <div class="mt-10 space-y-3 rounded-2xl bg-white/[0.06] p-5 ring-1 ring-white/10 backdrop-blur" aria-hidden="true">
                    @foreach([['Website redesign', 'w-3/4', 'bg-blue-500', 'ml-0'], ['Booking engine', 'w-1/2', 'bg-accent-400', 'ml-[20%]'], ['Brand guidelines', 'w-2/5', 'bg-violet-500', 'ml-[45%]']] as [$label, $w, $c, $ml])
                        <div class="flex items-center gap-3">
                            <span class="w-32 shrink-0 truncate text-xs text-slate-400">{{ $label }}</span>
                            <div class="relative h-2.5 flex-1 rounded-full bg-white/[0.06]">
                                <div class="absolute inset-y-0 {{ $ml }} {{ $w }} rounded-full {{ $c }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="relative text-xs text-slate-500">&copy; {{ date('Y') }} LITUS · {{ config('app.name') }}</p>
        </aside>

        {{-- Form panel --}}
        <main class="flex min-h-full flex-col items-center justify-center px-5 py-12 sm:px-10 bg-canvas lg:bg-white">
            <div class="w-full max-w-sm">
                <img src="{{ asset('images/logo/Logo---H.jpg.jpeg') }}" alt="LITUS Project Management Tool" class="mb-10 h-12 w-auto lg:hidden mix-blend-multiply">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
