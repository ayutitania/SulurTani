@extends('layouts.admin')

@section('title', 'Dashboard - Admin Sulur Tani')
@section('breadcrumb', 'Dashboard Ringkasan')

@section('content')
    @php
        $kpis = [
            [
                'label' => 'Total Tanaman Induk',
                'value' => $totalPlants,
                'sub' => $sayurCount.' Sayuran · '.$buahCount.' Buah',
                'subClass' => 'text-primary',
                'iconBg' => 'bg-primary-soft text-primary',
                'icon' => 'leaf',
            ],
            [
                'label' => 'Total Varietas Terdaftar',
                'value' => $totalVarieties,
                'sub' => $averageVarietiesLabel.' varietas per tanaman induk',
                'subClass' => 'text-text-secondary',
                'iconBg' => 'bg-primary-soft text-primary',
                'icon' => 'sprout',
            ],
            [
                'label' => 'Total Fase & Pupuk',
                'value' => $totalStages,
                'sub' => $totalFertilizers.' jadwal pupuk terdaftar',
                'subClass' => 'text-text-secondary',
                'iconBg' => 'bg-accent-soft text-phase-panen-text',
                'icon' => 'layers',
            ],
            [
                'label' => 'Varietas Musim Kemarau',
                'value' => $dryVarietyCount,
                'sub' => $dryRangeShort.' (+ Sepanjang Tahun)',
                'subClass' => 'text-[#075985]',
                'iconBg' => 'bg-[#E0F2FE] text-[#075985]',
                'icon' => 'sun',
            ],
            [
                'label' => 'Varietas Musim Hujan',
                'value' => $rainVarietyCount,
                'sub' => $rainRangeShort.' (+ Sepanjang Tahun)',
                'subClass' => 'text-[#991B1B]',
                'iconBg' => 'bg-[#FEE2E2] text-[#991B1B]',
                'icon' => 'rain',
            ],
        ];
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">Ringkasan Data Agronomi</h1>
            <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                Pantau total komoditas induk, ketersediaan varietas musiman Bali, dan pembaruan terbaru.
            </p>
        </div>
        <a href="{{ route('admin.varieties.index') }}"
           class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Kelola Varietas</span>
        </a>
    </div>

    {{-- Kartu KPI --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($kpis as $kpi)
            <div class="rounded-2xl border border-[#E2E8E4] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,20,0.03)] 2xl:p-5">
                <div class="flex items-start justify-between gap-2.5">
                    <p class="pt-0.5 text-[13px] font-medium leading-snug text-text-secondary">{{ $kpi['label'] }}</p>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl 2xl:h-10 2xl:w-10 {{ $kpi['iconBg'] }}">
                        @if ($kpi['icon'] === 'leaf')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c0-8.5 5.5-14.5 15.5-15.5C21 14 15 20 6.5 20H5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c1.5-4.5 4.5-8 9-10.5" />
                            </svg>
                        @elseif ($kpi['icon'] === 'sprout')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20v-8" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12c0-4 2.5-6.5 6.5-6.5 0 4-2.5 6.5-6.5 6.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15c0-3.5-2.2-5.5-5.5-5.5 0 3.5 2.2 5.5 5.5 5.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 20h8" />
                            </svg>
                        @elseif ($kpi['icon'] === 'layers')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 4 8.5 4.5L12 13 3.5 8.5 12 4Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.5 7.5 4 7.5-4M4.5 16.5l7.5 4 7.5-4" />
                            </svg>
                        @elseif ($kpi['icon'] === 'sun')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="12" r="4" />
                                <path stroke-linecap="round" d="M12 2.75v2M12 19.25v2M4.75 12h-2M21.25 12h-2M5.4 5.4l1.4 1.4M17.2 17.2l1.4 1.4M18.6 5.4l-1.4 1.4M6.8 17.2 5.4 18.6" />
                            </svg>
                        @else
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 15.5a4 4 0 0 1-.4-8 5.5 5.5 0 0 1 10.6 1.2A3.4 3.4 0 0 1 17 15.5H7Z" />
                                <path stroke-linecap="round" d="M8.5 18.5 8 20m4-1.5-.5 1.5m4-1.5-.5 1.5" />
                            </svg>
                        @endif
                    </span>
                </div>
                <p class="mt-2 text-[32px] font-bold leading-none tracking-tight text-text-primary">{{ $kpi['value'] }}</p>
                <p class="mt-2.5 text-xs font-medium leading-snug {{ $kpi['subClass'] }}">{{ $kpi['sub'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
        {{-- Terakhir diperbarui --}}
        <section class="rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_2px_rgba(16,24,20,0.03)]" aria-labelledby="recent-heading">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#EEF2EF] px-5 py-4 sm:px-6">
                <div>
                    <h2 id="recent-heading" class="text-lg font-bold tracking-tight text-text-primary">Terakhir Diperbarui</h2>
                    <p class="mt-1 text-sm text-text-secondary">Riwayat perubahan data varietas dan durasi fase tanam terbaru.</p>
                </div>
                <a href="{{ route('admin.varieties.index') }}"
                   class="rounded-lg px-2 py-1 text-[13px] font-semibold text-primary transition-colors hover:bg-primary-soft">
                    Lihat Semua
                </a>
            </div>

            @if ($recentItems->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-text-secondary sm:px-6">
                    Belum ada data yang diperbarui. Mulai dengan menambahkan tanaman induk atau varietas bibit.
                </div>
            @else
                <ul class="divide-y divide-[#EEF2EF]">
                    @foreach ($recentItems as $item)
                        @php
                            $thumbUrl = $item['image'] ? asset($item['image']) : asset('images/logo.png');
                            $isFallback = ! $item['image'];
                        @endphp
                        <li class="flex flex-wrap items-center gap-3 px-5 py-4 sm:flex-nowrap sm:gap-4 sm:px-6">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#E2E8E4] bg-primary-soft">
                                <img src="{{ $thumbUrl }}"
                                     alt="Gambar {{ $item['title'] }}"
                                     class="h-full w-full {{ $isFallback ? 'object-contain p-1.5' : 'object-cover' }}"
                                     loading="lazy">
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-sm font-bold text-text-primary">{{ $item['title'] }}</p>
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                        'bg-accent-soft text-phase-panen-text' => $item['badge_group'] === 'buah',
                                        'bg-primary-soft text-primary' => $item['badge_group'] !== 'buah',
                                    ])>
                                        {{ $item['badge'] }}
                                    </span>
                                </div>
                                <p class="mt-1 line-clamp-1 text-sm text-text-secondary">{{ $item['description'] }}</p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3 pl-[60px] sm:pl-0">
                                <span class="whitespace-nowrap text-xs font-medium text-text-secondary">{{ $item['time_label'] }}</span>
                                <a href="{{ $item['url'] }}"
                                   class="inline-flex h-9 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-4 text-xs font-semibold text-text-primary transition-colors hover:border-primary/40 hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                    Edit
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <div class="flex min-w-0 flex-col gap-5">
            {{-- Periode musim aktif --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6" aria-labelledby="season-active-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="season-active-heading" class="text-lg font-bold tracking-tight text-text-primary">Periode Musim Aktif</h2>
                    <span class="inline-flex items-center rounded-full bg-accent-soft px-2.5 py-1 text-[11px] font-semibold text-phase-panen-text">
                        {{ $activeSeasonReference }}
                    </span>
                </div>

                <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-text-secondary">
                    <span class="h-1.5 w-1.5 rounded-full {{ $activeSeason === 'hujan' ? 'bg-[#991B1B]' : 'bg-[#075985]' }}"></span>
                    <span>Musim aktif saat ini:</span>
                    <span class="{{ $activeSeason === 'hujan' ? 'text-[#991B1B]' : 'text-[#075985]' }}">{{ $activeSeasonLabel }}</span>
                    <span class="font-normal text-text-secondary/80">· {{ $season->auto_detect ? 'otomatis' : 'manual' }}</span>
                </p>

                <div class="mt-3.5 space-y-3">
                    <div class="rounded-xl px-4 py-3.5 {{ $activeSeason === 'hujan' ? 'bg-[#FEE2E2] text-[#991B1B] ring-2 ring-[#991B1B]/15' : 'bg-[#FEE2E2]/65 text-[#991B1B]' }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold">Musim Hujan</p>
                            @if ($activeSeason === 'hujan')
                                <span class="rounded-full bg-white/60 px-2.5 py-0.5 text-[11px] font-semibold">Berlangsung</span>
                            @endif
                        </div>
                        <p class="mt-1.5 text-sm {{ $activeSeason === 'hujan' ? '' : 'opacity-80' }}">{{ $rainRangeLabel }} ({{ $rainMonthCount }})</p>
                    </div>

                    <div class="rounded-xl px-4 py-3.5 {{ $activeSeason === 'kemarau' ? 'bg-[#E0F2FE] text-[#075985] ring-2 ring-[#075985]/15' : 'bg-[#E0F2FE]/65 text-[#075985]' }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-bold">Musim Kemarau</p>
                            @if ($activeSeason === 'kemarau')
                                <span class="rounded-full bg-white/60 px-2.5 py-0.5 text-[11px] font-semibold">Berlangsung</span>
                            @endif
                        </div>
                        <p class="mt-1.5 text-sm {{ $activeSeason === 'kemarau' ? '' : 'opacity-80' }}">{{ $dryRangeLabel }} ({{ $dryMonthCount }})</p>
                    </div>
                </div>

                <a href="{{ route('admin.seasons.index') }}"
                   class="mt-4 inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl border border-[#E2E8E4] bg-white px-4 text-sm font-semibold text-text-primary transition-colors hover:border-primary/40 hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h10m4 0h2M4 12h2m4 0h10M4 17h10m4 0h2" />
                        <circle cx="16" cy="7" r="2" />
                        <circle cx="8" cy="12" r="2" />
                        <circle cx="16" cy="17" r="2" />
                    </svg>
                    <span>Ubah Periode Musim</span>
                </a>
            </section>

            {{-- Pintasan cepat --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6" aria-labelledby="shortcuts-heading">
                <h2 id="shortcuts-heading" class="text-base font-bold tracking-tight text-text-primary">Pintasan Cepat</h2>
                <ul class="mt-3 space-y-1.5">
                    @php
                        $shortcuts = [
                            ['label' => 'Tambah Tanaman Induk', 'url' => route('admin.plants.create')],
                            ['label' => 'Tambah Varietas Bibit', 'url' => route('admin.varieties.create')],
                            ['label' => 'Kelola Fase & Jadwal Pupuk', 'url' => route('admin.varieties.index', ['tab' => 'fase'])],
                            ['label' => 'Atur Musim & Pesan Rekomendasi', 'url' => route('admin.seasons.index')],
                        ];
                    @endphp
                    @foreach ($shortcuts as $shortcut)
                        <li>
                            <a href="{{ $shortcut['url'] }}"
                               class="group flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-text-secondary transition-colors hover:bg-primary-soft hover:text-primary">
                                <span>{{ $shortcut['label'] }}</span>
                                <svg class="h-4 w-4 shrink-0 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 6 6 6-6 6" />
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
@endsection
