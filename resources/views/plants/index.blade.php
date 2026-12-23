@extends('layouts.app')

@section('title', 'Katalog Tanaman Induk — Sulur Tani')
@section('meta_description', 'Jelajahi komoditas sayur dan buah untuk lahan Bali. Saring berdasarkan kategori, zona lahan, dan musim ideal tanam.')

@section('content')
    <section class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <header>
            <h1 class="text-3xl font-bold tracking-tight text-text-primary sm:text-[34px] sm:leading-tight">
                Katalog Tanaman Induk
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-text-secondary sm:text-base">
                Pilih komoditas induk untuk melihat seluruh varietas bibit, linimasa fase, dan kecocokan lahan Bali.
            </p>
        </header>

        <form method="GET"
              action="{{ route('plants.index') }}"
              class="mt-6 rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6"
              role="search"
              aria-label="Filter katalog tanaman">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[1.7fr_1fr_1fr_1fr]">
                <div>
                    <label for="filter-q" class="block text-xs font-semibold text-text-primary">Cari Komoditas</label>
                    <div class="relative mt-1.5">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.5 5.5a7.5 7.5 0 0 0 11.15 11.15Z" />
                        </svg>
                        <input id="filter-q"
                               name="q"
                               type="search"
                               value="{{ $filters['q'] }}"
                               placeholder="Ketik nama tanaman (misal: Cabai, Kubis)..."
                               autocomplete="off"
                               class="h-11 w-full rounded-xl border border-[#E2E8E4] bg-white pl-10 pr-4 text-sm text-text-primary placeholder:text-text-secondary focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                </div>

                <div>
                    <label for="filter-category" class="block text-xs font-semibold text-text-primary">Kategori</label>
                    <div class="relative mt-1.5">
                        <select id="filter-category"
                                name="category"
                                onchange="this.form.submit()"
                                class="h-11 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white pl-3.5 pr-9 text-sm text-text-primary focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected($filters['category'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                <div>
                    <label for="filter-altitude" class="block text-xs font-semibold text-text-primary">Zona Lahan</label>
                    <div class="relative mt-1.5">
                        <select id="filter-altitude"
                                name="altitude"
                                onchange="this.form.submit()"
                                class="h-11 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white pl-3.5 pr-9 text-sm text-text-primary focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua Zona</option>
                            @foreach ($altitudes as $value => $label)
                                <option value="{{ $value }}" @selected($filters['altitude'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>

                <div>
                    <label for="filter-season" class="block text-xs font-semibold text-text-primary">Musim Ideal</label>
                    <div class="relative mt-1.5">
                        <select id="filter-season"
                                name="season"
                                onchange="this.form.submit()"
                                class="h-11 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white pl-3.5 pr-9 text-sm text-text-primary focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua Musim</option>
                            @foreach ($seasons as $value => $label)
                                <option value="{{ $value }}" @selected($filters['season'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                </div>
            </div>

            <button type="submit" class="sr-only">Terapkan Filter</button>

            <div class="mt-5 flex flex-col gap-3 border-t border-[#E2E8E4] pt-4 text-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="text-text-secondary" aria-live="polite">
                    Menampilkan <span class="font-semibold text-text-primary">{{ $plants->count() }}</span>
                    dari <span class="font-semibold text-text-primary">{{ $totalPlants }}</span> komoditas
                </p>
                <a href="{{ route('plants.index') }}"
                   @class([
                       'shrink-0 font-semibold text-primary underline underline-offset-4 transition-colors hover:text-primary-hover',
                       'opacity-60' => ! $hasActiveFilters,
                   ])
                   @if (! $hasActiveFilters) aria-disabled="true" @endif>
                    Reset Semua Filter
                </a>
            </div>
        </form>

        @if ($plants->isNotEmpty())
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($plants as $plant)
                    <x-plant-card :plant="$plant" />
                @endforeach
            </div>
        @else
            <div class="mt-8 flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#CBD5CE] bg-white px-6 py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-primary-soft text-primary">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.5 5.5a7.5 7.5 0 0 0 11.15 11.15Z" />
                    </svg>
                </span>
                <h2 class="mt-4 text-lg font-bold tracking-tight text-text-primary">Tanaman tidak ditemukan</h2>
                <p class="mt-2 max-w-md text-sm leading-relaxed text-text-secondary">
                    Belum ada komoditas yang cocok dengan pencarian atau filter Anda. Coba kata kunci lain atau reset semua filter untuk melihat seluruh katalog.
                </p>
                <a href="{{ route('plants.index') }}"
                   class="mt-6 inline-flex items-center justify-center rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover">
                    Reset Semua Filter
                </a>
            </div>
        @endif
    </section>
@endsection
