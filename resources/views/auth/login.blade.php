<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1F5E3B">
    <title>Masuk Admin — Sulur Tani</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface-bg px-4 py-10 font-sans text-text-primary antialiased">
    <div class="w-full max-w-[440px]">
        <div class="mb-6 flex justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5" aria-label="Sulur Tani - Beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sulur Tani" class="h-11 w-auto">
                <span class="text-2xl font-bold tracking-tight text-primary">Sulur Tani</span>
                <span class="rounded-full bg-accent-soft px-2.5 py-1 text-[11px] font-semibold text-phase-panen-text">Admin</span>
            </a>
        </div>

        <div class="rounded-2xl border border-[#E2E8E4] bg-white p-6 shadow-[0_8px_30px_rgba(16,24,20,0.05)] sm:p-8">
            <div class="text-center">
                <h1 class="text-2xl font-bold tracking-tight text-text-primary">Masuk Panel Admin</h1>
                <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                    Kelola data tanaman, varietas, fase tumbuh, dan periode musim Bali Sulur Tani.
                </p>
            </div>

            @if (session('success'))
                <div role="status" aria-live="polite"
                     class="mt-5 flex items-start gap-2.5 rounded-xl border border-primary/20 bg-primary-soft px-3.5 py-3 text-sm font-medium text-primary">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.5 12.3 2.4 2.4 4.6-5" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert"
                     class="mt-5 flex items-start gap-2.5 rounded-xl border border-[#FCA5A5]/50 bg-[#FEE2E2] px-3.5 py-3 text-sm font-medium text-[#991B1B]">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert"
                     class="mt-5 flex items-start gap-2.5 rounded-xl border border-[#FCA5A5]/50 bg-[#FEE2E2] px-3.5 py-3 text-sm font-medium text-[#991B1B]">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4" novalidate>
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Alamat Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-secondary/70">
                            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6" />
                            </svg>
                        </span>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="nama@sulurtani.test"
                               @class([
                                   'h-12 w-full rounded-xl border bg-white pl-11 pr-4 text-sm font-medium text-text-primary transition-colors placeholder:font-normal placeholder:text-text-secondary/60 focus:outline-none focus:ring-2',
                                   'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' => $errors->has('email'),
                                   'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' => ! $errors->has('email'),
                               ])
                               aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div x-data="{ showPassword: false }">
                    <label for="password" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-secondary/70">
                            <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <rect x="4.5" y="10.5" width="15" height="10" rx="2.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10.5V8a4 4 0 0 1 8 0v2.5M12 14.5v2.5" />
                            </svg>
                        </span>
                        <input id="password"
                               name="password"
                               :type="showPassword ? 'text' : 'password'"
                               type="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               @class([
                                   'h-12 w-full rounded-xl border bg-white pl-11 pr-12 text-sm font-medium text-text-primary transition-colors placeholder:font-normal placeholder:text-text-secondary/60 focus:outline-none focus:ring-2',
                                   'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' => $errors->has('password'),
                                   'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' => ! $errors->has('password'),
                               ])
                               aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                        <button type="button"
                                @click="showPassword = ! showPassword"
                                class="absolute right-2.5 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-text-secondary transition-colors hover:bg-primary-soft hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                :aria-pressed="showPassword.toString()">
                            <svg x-show="! showPassword" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 3.5l17 17M10.6 6.2c.45-.08.92-.12 1.4-.12 6 0 9.5 5.92 9.5 5.92a16.6 16.6 0 0 1-2.55 3.2M6.4 7.9A16.2 16.2 0 0 0 2.5 12s3.5 5.92 9.5 5.92c1.38 0 2.65-.28 3.8-.72M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-3 pt-0.5">
                    <label for="remember" class="inline-flex cursor-pointer items-center gap-2 text-sm text-text-secondary">
                        <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))
                               class="h-4 w-4 rounded border-[#C7D2CB] text-primary accent-[#1F5E3B] focus:ring-primary/30">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit"
                        class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H4" />
                    </svg>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>
        </div>

        <div class="mt-5 flex flex-col items-center gap-2 text-center text-xs text-text-secondary">
            <p>Panel khusus pengelola Sulur Tani. Sesi Anda dilindungi autentikasi admin.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-semibold text-primary transition-colors hover:text-primary-hover">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</body>
</html>
