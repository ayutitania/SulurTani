@extends('layouts.app')

@section('title', $plant->name.' — Detail Tanaman & Linimasa | Sulur Tani')
@section('meta_description', \Illuminate\Support\Str::limit($plant->summary, 150))

@php
    $categoryLabel = \App\Models\Plant::CATEGORY_LABELS[$plant->category]
        ?? ucfirst(str_replace('_', ' ', (string) $plant->category));
    $seasonLabel = \App\Models\Plant::SEASON_LABELS[$plant->ideal_season] ?? 'Sepanjang Tahun';
    $imageUrl = $plant->image_path ? asset($plant->image_path) : asset('images/logo.png');
    $rainShort = $activeVariety ? trim(explode('(', $activeVariety->rain_tolerance)[0]) : null;

    $phaseActiveClasses = [
        'semai' => 'border-primary bg-phase-persemaian-bg text-phase-persemaian-text',
        'vegetatif' => 'border-primary bg-phase-vegetatif-bg text-phase-vegetatif-text',
        'bunga' => 'border-primary bg-phase-pembungaan-bg text-phase-pembungaan-text',
        'buah' => 'border-primary bg-phase-pembuahan-bg text-phase-pembuahan-text',
        'panen' => 'border-primary bg-phase-panen-bg text-phase-panen-text',
    ];
@endphp

@section('content')
    <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm text-text-secondary">
                <li>
                    <a href="{{ route('home') }}" class="transition-colors hover:text-primary">Beranda</a>
                </li>
                <li aria-hidden="true" class="text-text-secondary/60">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                    </svg>
                </li>
                <li>
                    <a href="{{ route('plants.index') }}" class="transition-colors hover:text-primary">Katalog Tanaman</a>
                </li>
                <li aria-hidden="true" class="text-text-secondary/60">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                    </svg>
                </li>
                <li aria-current="page" class="font-semibold text-text-primary">{{ $plant->name }}</li>
            </ol>
        </nav>

        <section class="mt-5 grid gap-8 lg:grid-cols-2 lg:items-center lg:gap-10">
            <div class="overflow-hidden rounded-2xl border border-[#E2E8E4] bg-primary-soft">
                @if ($plant->image_path)
                    <img src="{{ $imageUrl }}"
                         alt="{{ $plant->name }}"
                         class="aspect-[4/3] h-full w-full object-cover">
                @else
                    <div class="flex aspect-[4/3] w-full items-center justify-center bg-gradient-to-br from-primary-soft via-[#F1F7F2] to-accent-soft">
                        <img src="{{ $imageUrl }}" alt="Logo Sulur Tani" class="h-28 w-auto opacity-85">
                    </div>
                @endif
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary">
                        {{ $categoryLabel }}
                    </span>
                    <span class="inline-flex items-center rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-phase-panen-text">
                        {{ $plant->varieties->count() }} Varietas Tersedia
                    </span>
                </div>

                <h1 class="mt-3 text-3xl font-bold tracking-tight text-text-primary sm:text-4xl">
                    {{ $plant->name }}
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-relaxed text-text-secondary sm:text-base">
                    {{ $plant->summary }}
                </p>

                <dl class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-[#E2E8E4] bg-white p-3">
                        <dt class="text-[11px] font-medium leading-snug text-text-secondary">Estimasi Panen</dt>
                        <dd class="mt-1.5 text-[13px] font-bold leading-snug text-text-primary">{{ $harvestEstimate }}</dd>
                    </div>
                    <div class="rounded-xl border border-[#E2E8E4] bg-white p-3">
                        <dt class="text-[11px] font-medium leading-snug text-text-secondary">pH Tanah Ideal</dt>
                        <dd class="mt-1.5 text-[13px] font-bold leading-snug text-text-primary">{{ $plant->soil_ph }}</dd>
                    </div>
                    <div class="rounded-xl border border-[#E2E8E4] bg-white p-3">
                        <dt class="text-[11px] font-medium leading-snug text-text-secondary">Kebutuhan Air</dt>
                        <dd class="mt-1.5 text-[13px] font-bold leading-snug text-text-primary">{{ $activeVariety?->water_need ?? '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-[#E2E8E4] bg-white p-3">
                        <dt class="text-[11px] font-medium leading-snug text-text-secondary">Musim Ideal</dt>
                        <dd class="mt-1.5 text-[13px] font-bold leading-snug text-text-primary">{{ $seasonLabel }}</dd>
                    </div>
                </dl>
            </div>
        </section>

        <section class="mt-8 rounded-2xl border border-[#E2E8E4] bg-white p-5 sm:p-7" aria-labelledby="variety-picker-heading">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
                <div>
                    <h2 id="variety-picker-heading" class="text-xl font-bold tracking-tight text-text-primary">
                        Pilih Varietas Bibit
                    </h2>
                    <p class="mt-1 text-sm text-text-secondary">
                        Linimasa dan estimasi hari panen di bawah menyesuaikan varietas yang Anda pilih.
                    </p>
                </div>
                <a href="{{ route('compare.index', ['tanaman' => $plant->slug]) }}"
                   class="inline-flex shrink-0 items-center gap-1.5 self-start text-sm font-semibold text-primary transition-colors hover:text-primary-hover">
                    <span>Bandingkan semua varietas</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0-6-6m6 6-6 6" />
                    </svg>
                </a>
            </div>

            @if ($plant->varieties->isNotEmpty())
                <div class="mt-5 flex flex-wrap gap-2.5" role="group" aria-label="Pilih varietas bibit">
                    @foreach ($plant->varieties as $variety)
                        @php $isActiveVariety = $activeVariety && $variety->id === $activeVariety->id; @endphp
                        <a href="{{ route('plants.show', ['plant' => $plant->slug, 'varietas' => $variety->slug]) }}"
                           @class([
                               'inline-flex items-center rounded-full border px-5 py-2.5 text-sm font-semibold transition-colors',
                               'border-primary bg-primary-soft text-primary ring-1 ring-primary' => $isActiveVariety,
                               'border-[#E2E8E4] bg-white text-text-primary hover:border-primary/40 hover:bg-primary-soft/40' => ! $isActiveVariety,
                           ])
                           @if ($isActiveVariety) aria-current="true" @endif>
                            {{ $variety->variety_name }} &middot; {{ $variety->days_to_harvest }} hari
                        </a>
                    @endforeach
                </div>
            @else
                <p class="mt-5 text-sm text-text-secondary">Belum ada varietas bibit untuk tanaman ini.</p>
            @endif

            @if ($activeVariety)
                <div class="mt-4 flex flex-col gap-3 rounded-xl bg-primary-soft/50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-text-primary">
                            Keunggulan {{ $activeVariety->variety_name }}
                        </p>
                        <p class="mt-1 text-sm leading-relaxed text-text-secondary">
                            {{ $activeVariety->pros }}
                        </p>
                    </div>
                    <span class="inline-flex shrink-0 items-center self-start whitespace-nowrap rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-phase-vegetatif-text sm:self-center"
                          title="Toleransi hujan: {{ $activeVariety->rain_tolerance }}">
                        Toleransi Hujan: {{ $rainShort }}
                    </span>
                </div>
            @endif
        </section>

        <section class="mt-10"
                 aria-labelledby="timeline-heading"
                 x-data="{ activeStage: 0 }">
            <h2 id="timeline-heading" class="text-2xl font-bold tracking-tight text-text-primary">
                Linimasa Fase Perkembangan
            </h2>
            <p class="mt-1.5 text-sm text-text-secondary">
                Klik setiap fase untuk melihat tugas perawatan, dosis pupuk, dan antisipasi hama.
            </p>

            @if ($timeline->isEmpty())
                <p class="mt-6 rounded-2xl border border-[#E2E8E4] bg-white p-6 text-sm text-text-secondary">
                    Data fase perkembangan untuk tanaman ini belum tersedia.
                </p>
            @else
                <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5" role="group" aria-label="Fase perkembangan {{ $plant->name }}">
                    @foreach ($timeline as $index => $stage)
                        @php $activeClasses = $phaseActiveClasses[$stage['key']] ?? 'border-primary bg-primary-soft text-primary'; @endphp
                        <button type="button"
                                id="stage-button-{{ $index }}"
                                aria-controls="stage-panel-{{ $index }}"
                                :aria-pressed="(activeStage === {{ $index }}).toString()"
                                @click="activeStage = {{ $index }}"
                                class="rounded-xl border px-4 py-3.5 text-left transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                                :class="activeStage === {{ $index }} ? '{{ $activeClasses }}' : 'border-[#E2E8E4] bg-white text-text-primary hover:border-primary/40 hover:bg-primary-soft/30'">
                            <span class="block text-xs font-medium"
                                  :class="activeStage === {{ $index }} ? 'opacity-80' : 'text-text-secondary'">
                                Fase {{ $stage['order'] }}
                            </span>
                            <span class="mt-1 block text-[15px] font-bold leading-snug">{{ $stage['name'] }}</span>
                            <span class="mt-1 block text-xs font-medium"
                                  :class="activeStage === {{ $index }} ? 'opacity-80' : 'text-text-secondary'">
                                {{ $stage['range_label'] }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-4">
                    @foreach ($timeline as $index => $stage)
                        <div id="stage-panel-{{ $index }}"
                             aria-labelledby="stage-button-{{ $index }}"
                             x-show="activeStage === {{ $index }}"
                             @if ($index !== 0) x-cloak @endif
                             class="rounded-2xl border border-[#E2E8E4] bg-white p-5 sm:p-7">
                            <div class="grid gap-7 lg:grid-cols-3 lg:gap-8">
                                <div>
                                    <h3 class="flex items-center gap-2 text-[15px] font-bold text-primary">
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        <span>Tugas Perawatan Utama</span>
                                    </h3>
                                    <p class="mt-3 text-sm leading-relaxed text-text-secondary">
                                        {{ $stage['care_guide'] }}
                                    </p>
                                </div>

                                <div>
                                    <h3 class="flex items-center gap-2 text-[15px] font-bold text-primary">
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20v-8" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12c0-4 2.5-6.5 6.5-6.5 0 4-2.5 6.5-6.5 6.5Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15c0-3.5-2.2-5.5-5.5-5.5 0 3.5 2.2 5.5 5.5 5.5Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 20h8" />
                                        </svg>
                                        <span>Pupuk &amp; Dosis</span>
                                    </h3>
                                    <div class="mt-3 space-y-2.5 text-sm leading-relaxed text-text-secondary">
                                        @forelse ($stage['fertilizers'] as $fertilizer)
                                            <p>
                                                <span class="font-semibold text-text-primary">Hari ke-{{ $fertilizer->trigger_day }}:</span>
                                                {{ $fertilizer->fertilizer_name }} dosis {{ $fertilizer->dosage }} {{ \Illuminate\Support\Str::lcfirst($fertilizer->application_method) }}
                                            </p>
                                        @empty
                                            <p>Belum ada jadwal pemupukan pada fase ini.</p>
                                        @endforelse
                                    </div>
                                </div>

                                <div>
                                    <h3 class="flex items-center gap-2 text-[15px] font-bold text-[#B42318]">
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9c-2.2 0-4 1.8-4 4v1.8a4 4 0 0 0 8 0V13c0-2.2-1.8-4-4-4Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9V6.5M12 6.5 9.5 5M12 6.5 14.5 5M8 12H4.5m3.5 3.5H5.5m10.5-3.5h3.5m-3.5 3.5h2.5" />
                                        </svg>
                                        <span>Potensi Hama &amp; Penyakit</span>
                                    </h3>
                                    <div class="mt-3 space-y-2.5 text-sm leading-relaxed text-text-secondary">
                                        @forelse ($stage['common_issues'] as $issue)
                                            <p>{{ $issue }}</p>
                                        @empty
                                            <p>Belum ada catatan hama untuk fase ini.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mt-8 rounded-2xl bg-accent-soft p-6 sm:p-8" aria-labelledby="tips-heading">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-3xl">
                    <h2 id="tips-heading" class="flex items-center gap-2.5 text-lg font-bold tracking-tight text-text-primary sm:text-xl">
                        <svg class="h-5 w-5 shrink-0 text-phase-panen-text" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5m-15 0H3m15.364-6.364-1.06 1.06M6.696 17.304l-1.06 1.06m12.728 0-1.06-1.06M6.696 6.696 5.636 5.636M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                        </svg>
                        <span>Syarat Tumbuh &amp; Tips Khusus Bali</span>
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-text-primary/85 sm:text-[15px]">
                        {{ $plant->bali_tips }}
                    </p>
                    <p class="mt-2.5 text-xs leading-relaxed text-text-secondary">
                        pH tanah {{ $plant->soil_ph }} &middot; Jarak tanam {{ $plant->spacing_cm }} &middot; {{ $plant->sunlight }}
                    </p>
                </div>

                @if ($activeVariety)
                    <a href="{{ route('calendar.index', ['varietas' => $activeVariety->slug]) }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2.5 self-start rounded-xl bg-primary px-5 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 lg:self-center">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v4M16 3v4M3.5 9.5h17" />
                        </svg>
                        <span>Jadwalkan Varietas Ini di Kalender</span>
                    </a>
                @endif
            </div>
        </section>
    </div>
@endsection
