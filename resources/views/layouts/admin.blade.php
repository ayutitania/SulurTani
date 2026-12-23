<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1F5E3B">
    <title>@yield('title', 'Admin — Sulur Tani')</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-surface-bg font-sans text-text-primary antialiased">
    @php
        $adminUser = auth()->user();
        $adminName = $adminUser?->name ?? 'Made Putra';
        $adminInitials = collect(preg_split('/\s+/', trim($adminName)) ?: [])
            ->filter()
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        $adminLinks = [
            ['label' => 'Dashboard Ringkasan', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
            ['label' => 'Tanaman Induk', 'url' => route('admin.plants.index'), 'active' => request()->routeIs('admin.plants.*'), 'icon' => 'leaf'],
            ['label' => 'Varietas & Fase Tumbuh', 'url' => route('admin.varieties.index'), 'active' => request()->routeIs('admin.varieties.*'), 'icon' => 'sprout'],
            ['label' => 'Pengaturan Musim', 'url' => route('admin.seasons.index'), 'active' => request()->routeIs('admin.seasons.*'), 'icon' => 'calendar'],
        ];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-surface-bg lg:flex">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/30 lg:hidden"></div>

        <aside class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-[#E2E8E4] bg-white transition-transform duration-200 ease-out lg:sticky lg:inset-auto lg:top-0 lg:z-auto lg:h-screen"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex h-16 items-center gap-2.5 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5" aria-label="Sulur Tani Admin">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Sulur Tani" class="h-9 w-auto">
                    <span class="text-lg font-bold tracking-tight text-primary">Sulur Tani</span>
                </a>
                <span class="rounded-full bg-accent-soft px-2 py-0.5 text-[11px] font-semibold text-phase-panen-text">Admin</span>
                <button type="button"
                        @click="sidebarOpen = false"
                        class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg text-text-secondary transition-colors hover:bg-primary-soft lg:hidden"
                        aria-label="Tutup menu admin">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi admin">
                @foreach ($adminLinks as $link)
                    <a href="{{ $link['url'] }}"
                       @class([
                           'flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition-colors',
                           'bg-primary text-white shadow-sm' => $link['active'],
                           'text-text-secondary hover:bg-primary-soft hover:text-primary' => ! $link['active'],
                       ])
                       @if ($link['active']) aria-current="page" @endif>
                        @if ($link['icon'] === 'dashboard')
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
                                <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
                                <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
                                <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
                            </svg>
                        @elseif ($link['icon'] === 'leaf')
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c0-8.5 5.5-14.5 15.5-15.5C21 14 15 20 6.5 20H5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c1.5-4.5 4.5-8 9-10.5" />
                            </svg>
                        @elseif ($link['icon'] === 'sprout')
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20v-8" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12c0-4 2.5-6.5 6.5-6.5 0 4-2.5 6.5-6.5 6.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15c0-3.5-2.2-5.5-5.5-5.5 0 3.5 2.2 5.5 5.5 5.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 20h8" />
                            </svg>
                        @else
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v4M16 3v4M3.5 9.5h17" />
                            </svg>
                        @endif

                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-[#E2E8E4] px-4 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-xl px-2 py-2 text-sm font-medium text-text-secondary transition-colors hover:bg-primary-soft hover:text-primary">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-8 8M9 6H6.5A1.5 1.5 0 0 0 5 7.5v10A1.5 1.5 0 0 0 6.5 19h10a1.5 1.5 0 0 0 1.5-1.5V15" />
                    </svg>
                    <span>Lihat Situs Pengguna</span>
                </a>

                <div class="mt-3 flex items-center gap-3 border-t border-[#E2E8E4] px-2 pt-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-soft text-xs font-bold text-primary">{{ $adminInitials }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-text-primary">{{ $adminName }}</p>
                        <p class="truncate text-xs text-text-secondary">Agronomis Bali</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-2 py-2 text-sm font-medium text-[#B42318] transition-colors hover:bg-[#FEE4E2]">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H4" />
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-[#E2E8E4] bg-white px-4 sm:px-6 lg:px-8">
                <button type="button"
                        @click="sidebarOpen = true"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#E2E8E4] text-text-primary transition-colors hover:bg-primary-soft lg:hidden"
                        aria-label="Buka menu admin">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>

                <nav aria-label="Breadcrumb" class="min-w-0 truncate text-sm">
                    <span class="text-text-secondary">Admin</span>
                    <span class="mx-2 text-text-secondary/50">/</span>
                    <span class="font-semibold text-text-primary">@yield('breadcrumb', 'Dashboard')</span>
                </nav>

                <div class="ml-auto flex items-center gap-3 sm:gap-4">
                    <a href="{{ route('home') }}"
                       class="hidden items-center gap-2 rounded-xl border border-[#E2E8E4] bg-white px-4 py-2 text-sm font-semibold text-text-primary transition-colors hover:bg-surface-bg sm:inline-flex">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-8 8M9 6H6.5A1.5 1.5 0 0 0 5 7.5v10A1.5 1.5 0 0 0 6.5 19h10a1.5 1.5 0 0 0 1.5-1.5V15" />
                        </svg>
                        <span>Lihat Situs Pengguna</span>
                    </a>

                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $adminInitials }}</span>
                        <span class="hidden text-sm font-semibold text-text-primary md:block">{{ $adminName }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div role="status" aria-live="polite"
                         class="mb-5 flex items-start gap-3 rounded-2xl border border-primary/20 bg-primary-soft px-4 py-3.5 text-sm font-medium text-primary">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.3 2.4 2.4 4.6-5" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert"
                         class="mb-5 flex items-start gap-3 rounded-2xl border border-[#FCA5A5]/50 bg-[#FEE2E2] px-4 py-3.5 text-sm font-medium text-[#991B1B]">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
