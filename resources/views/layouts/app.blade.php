<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1F5E3B">
    <title>@yield('title', 'Sulur Tani — Pilih bibit, pahami fase, panen tepat waktu')</title>
    <meta name="description" content="@yield('meta_description', 'Sulur Tani adalah panduan edukatif dan perencana tanam sayur serta buah berbasis musim di Bali.')">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-surface-bg font-sans text-text-primary antialiased">
    @php
        $navLinks = [
            ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => 'Katalog Tanaman', 'url' => route('plants.index'), 'active' => request()->routeIs('plants.*')],
            ['label' => 'Bandingkan Bibit', 'url' => route('compare.index'), 'active' => request()->routeIs('compare.*')],
            ['label' => 'Kalender Tanam', 'url' => route('calendar.index'), 'active' => request()->routeIs('calendar.*')],
        ];
    @endphp

    <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-[#E2E8E4] bg-white">
        <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="Sulur Tani - Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sulur Tani" class="h-9 w-auto">
                <span class="text-xl font-bold tracking-tight text-primary">Sulur Tani</span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['url'] }}"
                       @class([
                           'rounded-full px-4 py-2 text-sm transition-colors',
                           'bg-primary-soft font-semibold text-primary' => $link['active'],
                           'font-medium text-text-secondary hover:bg-primary-soft/60 hover:text-primary' => ! $link['active'],
                       ])
                       @if ($link['active']) aria-current="page" @endif>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('calendar.index') }}"
                   class="hidden items-center justify-center rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover sm:inline-flex">
                    Mulai Rencana
                </a>

                <button type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E8E4] text-text-primary transition-colors hover:bg-primary-soft lg:hidden"
                        @click="open = ! open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-menu"
                        aria-label="Buka menu navigasi">
                    <svg x-show="! open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity class="border-t border-[#E2E8E4] bg-white lg:hidden">
            <nav class="mx-auto flex max-w-[1280px] flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Navigasi mobile">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['url'] }}"
                       @click="open = false"
                       @class([
                           'rounded-xl px-4 py-2.5 text-sm transition-colors',
                           'bg-primary-soft font-semibold text-primary' => $link['active'],
                           'font-medium text-text-secondary hover:bg-primary-soft/60 hover:text-primary' => ! $link['active'],
                       ])
                       @if ($link['active']) aria-current="page" @endif>
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('calendar.index') }}"
                   @click="open = false"
                   class="mt-2 inline-flex items-center justify-center rounded-full bg-primary px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-primary-hover">
                    Mulai Rencana
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-[#E2E8E4] bg-white">
        <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="max-w-lg">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5" aria-label="Sulur Tani - Beranda">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Sulur Tani" class="h-8 w-auto">
                        <span class="text-lg font-bold tracking-tight text-primary">Sulur Tani</span>
                    </a>
                    <p class="mt-2 text-xs leading-relaxed text-text-secondary sm:text-sm">
                        Panduan edukatif berbasis pola musim Kemarau (Apr–Okt) &amp; Hujan (Nov–Mar) di Bali.
                    </p>
                </div>

                <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium text-text-secondary" aria-label="Navigasi footer">
                    @foreach ($navLinks as $link)
                        <a href="{{ $link['url'] }}" class="transition-colors hover:text-primary">{{ $link['label'] }}</a>
                    @endforeach
                    <a href="{{ route('admin.dashboard') }}" class="text-text-secondary/80 transition-colors hover:text-primary">Panel Admin</a>
                </nav>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
