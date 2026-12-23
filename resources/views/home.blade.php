@extends('layouts.app')

@section('title', 'Sulur Tani — Pilih bibit, pahami fase, panen tepat waktu')

@section('content')
    @php
        $isRainySeason = $activeSeason === 'hujan';
        $seasonPillClass = $isRainySeason ? 'bg-primary text-white' : 'bg-[#075985] text-white';
        $seasonTintClass = $isRainySeason ? 'bg-[#FEE2E2] text-[#991B1B]' : 'bg-[#E0F2FE] text-[#075985]';
        $featuredImage = $featuredPlant?->image_path
            ? asset($featuredPlant->image_path)
            : asset('images/hero-bali.jpeg');
        $featuredAlt = $featuredPlant
            ? 'Tanaman '.$featuredPlant->name.' untuk '.$activeSeasonLabel.' di Bali'
            : 'Kebun sayur Bali pada '.$activeSeasonLabel;
        $seasons = \App\Models\Plant::SEASON_LABELS;
    @endphp

    {{-- Hero Section dengan gambar kebun Bali & overlay hijau gelap --}}
    <section class="relative overflow-hidden bg-[#143823]">
        <img src="{{ asset('images/hero-bali.jpeg') }}"
             alt="Pekebun merawat tanaman sayur di kebun Bali"
             class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#123320]/90 via-[#153D26]/75 to-[#123320]/35" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-[1280px] px-4 pb-20 pt-14 sm:px-6 sm:pb-24 sm:pt-18 lg:px-8 lg:pb-28 lg:pt-20">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-[#1F5E3B]/75 px-3.5 py-1.5 text-xs font-semibold text-white backdrop-blur-sm">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#9FE0B8]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c0-8.5 5.5-14.5 15.5-15.5C21 14 15 20 6.5 20H5Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c1.5-4.5 4.5-8 9-10.5" />
                    </svg>
                    <span>Panduan Musim Bali</span>
                </span>

                <h1 class="mt-5 text-3xl font-extrabold leading-[1.15] tracking-tight text-white sm:text-5xl sm:leading-[1.1]">
                    Pilih bibit, pahami fase, panen tepat waktu.
                </h1>

                <p class="mt-4 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
                    Rencanakan kebun sayur dan buah di Bali sesuai musim hujan atau kemarau, lengkap dengan jadwal pemupukan harian.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('plants.index') }}"
                       class="inline-flex items-center justify-center rounded-full border border-white/55 bg-white/10 px-6 py-2.5 text-sm font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60">
                        Jelajahi Tanaman
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Bar pencarian & filter musim mengambang --}}
    <div class="relative z-10 mx-auto -mt-8 max-w-4xl px-4 sm:px-6 lg:px-8">
        <form method="GET"
              action="{{ route('plants.index') }}"
              role="search"
              aria-label="Cari bibit dan musim tanam"
              class="flex flex-col gap-2 rounded-2xl border border-[#E2E8E4] bg-white p-2 shadow-[0_12px_32px_rgba(16,24,20,0.08)] sm:flex-row sm:items-center sm:rounded-full sm:p-2 sm:pl-5">
            <div class="flex min-w-0 flex-1 items-center gap-3 px-2 py-1 sm:px-0 sm:py-0">
                <svg class="h-[18px] w-[18px] shrink-0 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <circle cx="11" cy="11" r="6.5" />
                    <path stroke-linecap="round" d="m16 16 4 4" />
                </svg>
                <label for="home-search" class="sr-only">Cari tanaman atau varietas</label>
                <input id="home-search"
                       type="search"
                       name="q"
                       placeholder="Cari cabai, tomat, kubis, semangka..."
                       autocomplete="off"
                       class="w-full bg-transparent text-sm text-text-primary placeholder:text-text-secondary/75 focus:outline-none">
            </div>

            <div class="hidden h-7 w-px bg-[#E2E8E4] sm:block" aria-hidden="true"></div>

            <div class="relative sm:w-52">
                <label for="home-season" class="sr-only">Pilih musim tanam</label>
                <select id="home-season"
                        name="season"
                        class="h-10 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-[#F8FAF7] pl-3.5 pr-9 text-sm font-medium text-text-primary focus:border-primary focus:outline-none sm:border-0 sm:bg-transparent">
                    <option value="">Semua Musim · Bali</option>
                    @foreach ($seasons as $seasonKey => $seasonLabel)
                        <option value="{{ $seasonKey }}" @selected($seasonKey === $activeSeason)>
                            {{ $seasonLabel }} · Bali
                        </option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </div>

            <button type="submit"
                    class="inline-flex h-11 shrink-0 items-center justify-center rounded-xl bg-primary px-6 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 sm:rounded-full">
                Cari Bibit
            </button>
        </form>
    </div>

    {{-- Sorotan Musim Aktif Bali --}}
    <section class="mx-auto max-w-[1280px] px-4 py-14 sm:px-6 sm:py-16 lg:px-8" aria-labelledby="home-season-heading" data-season-banner>
        <div class="grid items-center gap-10 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:gap-14">
            <div class="relative mx-auto w-full max-w-lg lg:mx-0">
                <div class="overflow-hidden rounded-2xl border border-[#E2E8E4] bg-primary-soft shadow-[0_12px_30px_rgba(16,24,20,0.06)]">
                    <img src="{{ $featuredImage }}"
                         alt="{{ $featuredAlt }}"
                         class="aspect-[4/3] w-full object-cover">
                </div>

                {{-- Badge musim di sudut kiri atas foto --}}
                <div class="absolute -left-2 -top-3 flex h-[72px] w-[72px] flex-col items-center justify-center rounded-full shadow-md ring-4 ring-surface-bg sm:-left-4 sm:-top-4 sm:h-20 sm:w-20 {{ $seasonPillClass }}">
                    @if ($isRainySeason)
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 15.5a4 4 0 0 1-.4-8 5.5 5.5 0 0 1 10.6 1.2A3.4 3.4 0 0 1 17 15.5H7Z" />
                            <path stroke-linecap="round" d="M8.5 18.5 8 20m4-1.5-.5 1.5m4-1.5-.5 1.5" />
                        </svg>
                    @else
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path stroke-linecap="round" d="M12 2.75v2M12 19.25v2M4.75 12h-2M21.25 12h-2M5.4 5.4l1.4 1.4M17.2 17.2l1.4 1.4M18.6 5.4l-1.4 1.4M6.8 17.2 5.4 18.6" />
                        </svg>
                    @endif
                    <span class="mt-1 text-center text-[10px] font-bold leading-tight">{{ $activeSeasonLabel }}</span>
                </div>

                {{-- Badge aksen di sudut kanan bawah foto --}}
                <div class="absolute -bottom-3 -right-2 flex h-11 w-11 items-center justify-center rounded-full border border-[#E2E8E4] bg-accent-soft text-phase-panen-text shadow-sm ring-4 ring-surface-bg sm:-bottom-4 sm:-right-4" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-3.5 4.2-6 7.5-6 10.5a6 6 0 1 0 12 0c0-3-2.5-6.3-6-10.5Z" />
                    </svg>
                </div>
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $seasonTintClass }}">
                        {{ $seasonRangeLabel }} ({{ $seasonMonthCount }})
                    </span>
                    <span class="inline-flex items-center rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">
                        {{ $season->auto_detect ? 'Deteksi otomatis' : 'Musim aktif manual' }}
                    </span>
                </div>

                <h2 id="home-season-heading" class="mt-4 text-2xl font-bold tracking-tight text-text-primary sm:text-[32px] sm:leading-tight">
                    {{ $currentMonthLabel }} masuk {{ $activeSeasonLabel }} di Bali
                </h2>

                <p class="mt-4 text-base leading-relaxed text-text-secondary" data-season-message>
                    {{ $seasonMessage }}
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-5">
                    <a href="{{ route('calendar.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v4M16 3v4M3.5 9.5h17" />
                        </svg>
                        <span>Buat Kalender Tanam</span>
                    </a>

                    <a href="{{ route('compare.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-text-primary transition-colors hover:text-primary">
                        <span>Bandingkan Bibit</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5 5 5-5 5" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Rekomendasi Bulan Ini --}}
    <section class="bg-primary-soft/65 py-14 sm:py-16" aria-labelledby="recommendations-heading">
        <div class="mx-auto max-w-[1280px] px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 id="recommendations-heading" class="text-2xl font-bold tracking-tight text-text-primary sm:text-[30px]">
                    Rekomendasi Bulan Ini
                </h2>
                <p class="mt-2 text-sm text-text-secondary sm:text-base">
                    Pilihan tanaman induk terbaik untuk ditanam pada bulan {{ $currentMonthLabel }} di Bali.
                </p>
            </div>

            @if ($recommendedPlants->isNotEmpty())
                <div class="mt-9 grid gap-6 md:grid-cols-3">
                    @foreach ($recommendedPlants as $plant)
                        @php
                            $varietyCount = $plant->varieties->count();
                            $minDays = $plant->varieties->min('days_to_harvest');
                            $maxDays = $plant->varieties->max('days_to_harvest');
                            $daysText = ($minDays !== null && $maxDays !== null)
                                ? ($minDays === $maxDays ? "Panen {$minDays} hari. " : "Panen {$minDays}–{$maxDays} hari. ")
                                : '';
                            $imageUrl = $plant->image_path ? asset($plant->image_path) : asset('images/logo.png');
                        @endphp

                        <article class="flex flex-col overflow-hidden rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_3px_rgba(16,24,20,0.04)] transition-shadow duration-200 hover:shadow-lg">
                            <div class="aspect-[4/3] w-full overflow-hidden bg-primary-soft">
                                @if ($plant->image_path)
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $plant->name }}"
                                         class="h-full w-full object-cover"
                                         loading="lazy">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary-soft via-[#F1F7F2] to-accent-soft">
                                        <img src="{{ $imageUrl }}" alt="Logo Sulur Tani" class="h-20 w-auto opacity-85" loading="lazy">
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="text-lg font-bold tracking-tight text-text-primary">{{ $plant->name }}</h3>
                                    <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full bg-primary-soft px-2.5 py-1 text-[11px] font-semibold text-primary">
                                        {{ $varietyCount }} varietas
                                    </span>
                                </div>

                                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-text-secondary">
                                    {{ $daysText }}{{ $plant->summary }}
                                </p>

                                <a href="{{ route('plants.show', $plant->slug) }}"
                                   class="mt-5 inline-flex h-11 w-full items-center justify-center rounded-full bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                    Lihat Linimasa
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('plants.index') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition-colors hover:text-primary-hover">
                        <span>Lihat seluruh {{ $totalPlants }} komoditas di Katalog Tanaman</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5 5 5-5 5" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
