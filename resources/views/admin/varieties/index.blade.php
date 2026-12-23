@extends('layouts.admin')

@section('title', 'Varietas & Fase Tumbuh - Admin Sulur Tani')
@section('breadcrumb', 'Varietas & Fase Tumbuh')

@section('content')
    @php
        $seasonBadgeClasses = [
            'sepanjang_tahun' => 'bg-primary-soft text-primary',
            'kemarau' => 'bg-[#E0F2FE] text-[#075985]',
            'hujan' => 'bg-[#FEE2E2] text-[#991B1B]',
        ];
        $stageBadgeClasses = [
            'semai' => 'bg-phase-persemaian-bg text-phase-persemaian-text',
            'vegetatif' => 'bg-phase-vegetatif-bg text-phase-vegetatif-text',
            'bunga' => 'bg-phase-pembungaan-bg text-phase-pembungaan-text',
            'buah' => 'bg-phase-pembuahan-bg text-phase-pembuahan-text',
            'panen' => 'bg-phase-panen-bg text-phase-panen-text',
        ];
        $selectClass = 'h-11 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white pl-3.5 pr-10 text-sm font-medium text-text-primary transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">Varietas &amp; Fase Tumbuh</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-text-secondary">
                Atur varietas, kecocokan musim, zona ketinggian Bali, dan durasi fase yang terhubung ke Kalender Tanam.
            </p>
        </div>
        <a href="{{ route('admin.varieties.create') }}"
           class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Tambah Varietas</span>
        </a>
    </div>

    {{-- Tab halaman --}}
    <div class="mt-5 inline-flex rounded-full bg-[#EEF2EF] p-1" role="tablist" aria-label="Kelola varietas atau fase tumbuh">
        <a href="{{ route('admin.varieties.index') }}"
           role="tab"
           aria-selected="{{ $tab === 'varietas' ? 'true' : 'false' }}"
           @class([
               'inline-flex h-9 items-center justify-center gap-2 rounded-full px-4 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40',
               'bg-white text-primary shadow-sm' => $tab === 'varietas',
               'text-text-secondary hover:text-primary' => $tab !== 'varietas',
           ])>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20v-8" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12c0-4 2.5-6.5 6.5-6.5 0 4-2.5 6.5-6.5 6.5Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15c0-3.5-2.2-5.5-5.5-5.5 0 3.5 2.2 5.5 5.5 5.5Z" />
            </svg>
            <span>Varietas Bibit</span>
        </a>
        <a href="{{ route('admin.varieties.index', ['tab' => 'fase']) }}"
           role="tab"
           aria-selected="{{ $tab === 'fase' ? 'true' : 'false' }}"
           @class([
               'inline-flex h-9 items-center justify-center gap-2 rounded-full px-4 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40',
               'bg-white text-primary shadow-sm' => $tab === 'fase',
               'text-text-secondary hover:text-primary' => $tab !== 'fase',
           ])>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h13" />
                <circle cx="18.5" cy="12" r="1.5" />
            </svg>
            <span>Fase &amp; Pupuk</span>
        </a>
    </div>

    @if ($tab === 'varietas')
        {{-- Filter varietas --}}
        <div class="mt-5 rounded-2xl border border-[#E2E8E4] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,20,0.03)]">
            <form method="GET" action="{{ route('admin.varieties.index') }}" class="grid gap-3 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-center" role="search">
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-secondary/70">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <circle cx="11" cy="11" r="6.5" />
                            <path stroke-linecap="round" d="m16 16 4 4" />
                        </svg>
                    </span>
                    <label for="variety-search" class="sr-only">Cari nama varietas</label>
                    <input id="variety-search"
                           type="search"
                           name="q"
                           value="{{ $filters['q'] }}"
                           placeholder="Cari nama varietas..."
                           class="h-11 w-full rounded-xl border border-[#E2E8E4] bg-white pl-10 pr-4 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <button type="submit" class="sr-only">Cari</button>
                </div>

                <div class="relative">
                    <label for="filter-plant" class="sr-only">Filter tanaman induk</label>
                    <select id="filter-plant" name="plant_id" onchange="this.form.submit()" class="{{ $selectClass }}">
                        <option value="0">Semua Tanaman Induk</option>
                        @foreach ($plants as $plantOption)
                            <option value="{{ $plantOption->id }}" @selected($filters['plant_id'] === $plantOption->id)>{{ $plantOption->name }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                    </svg>
                </div>

                <div class="relative">
                    <label for="filter-season" class="sr-only">Filter musim</label>
                    <select id="filter-season" name="season" onchange="this.form.submit()" class="{{ $selectClass }}">
                        <option value="">Semua Musim</option>
                        @foreach ($seasons as $seasonValue => $seasonLabel)
                            <option value="{{ $seasonValue }}" @selected($filters['season'] === $seasonValue)>{{ $seasonLabel }}</option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                    </svg>
                </div>

                @if ($filters['q'] !== '' || $filters['plant_id'] > 0 || $filters['season'] !== '')
                    <a href="{{ route('admin.varieties.index') }}"
                       class="inline-flex h-11 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-4 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel varietas --}}
        <section class="mt-5 overflow-hidden rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_2px_rgba(16,24,20,0.03)]" aria-label="Daftar varietas bibit">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1040px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-[#EEF2EF] bg-[#FBFCFB] text-[13px] font-medium text-text-secondary">
                            <th scope="col" class="px-6 py-4 font-medium">Nama Varietas</th>
                            <th scope="col" class="w-[130px] px-4 py-4 font-medium">Tanaman Induk</th>
                            <th scope="col" class="w-[150px] px-4 py-4 font-medium">Kategori Musim</th>
                            <th scope="col" class="w-[240px] px-4 py-4 font-medium">Zona Ketinggian Bali</th>
                            <th scope="col" class="w-[130px] px-4 py-4 font-medium">Total Hari Panen</th>
                            <th scope="col" class="w-[170px] px-6 py-4 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF2EF]">
                        @forelse ($varieties as $variety)
                            @php
                                $plant = $variety->plant;
                                $seasonKey = $plant?->ideal_season;
                            @endphp
                            <tr class="align-middle transition-colors hover:bg-[#FAFCFA]">
                                <td class="px-6 py-4">
                                    <p class="max-w-[220px] text-[15px] font-bold leading-snug text-text-primary">{{ $variety->variety_name }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($plant)
                                        <a href="{{ route('admin.varieties.index', ['tab' => 'fase', 'tanaman' => $plant->id]) }}"
                                           class="text-sm text-text-primary underline-offset-2 transition-colors hover:text-primary hover:underline"
                                           title="Kelola fase tumbuh {{ $plant->name }}">
                                            {{ $plant->name }}
                                        </a>
                                    @else
                                        <span class="text-sm text-text-secondary">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $seasonBadgeClasses[$seasonKey] ?? 'bg-[#F1F4F2] text-text-secondary' }}">
                                        {{ \App\Models\Plant::SEASON_LABELS[$seasonKey] ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="max-w-[220px] text-sm leading-relaxed text-text-secondary">
                                        {{ \App\Models\Plant::ALTITUDE_DESCRIPTIONS[$plant?->altitude_zone] ?? '—' }}
                                    </p>
                                </td>
                                <td class="px-4 py-4">
                                    <span class="whitespace-nowrap text-sm font-bold text-primary">{{ $variety->days_to_harvest }} hari</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.varieties.edit', $variety) }}"
                                           class="inline-flex h-9 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-3.5 text-xs font-semibold text-text-primary transition-colors hover:border-primary/40 hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                            Edit
                                        </a>
                                        <form method="POST"
                                              action="{{ route('admin.varieties.destroy', $variety) }}"
                                              onsubmit="return confirm('Hapus varietas ini? Rencana kalender pengguna yang memakai varietas ini akan kembali ke varietas pertama.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex h-9 items-center justify-center rounded-xl border border-[#F3C6C2] bg-white px-3.5 text-xs font-semibold text-[#B42318] transition-colors hover:border-[#B42318]/40 hover:bg-[#FEF3F2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B42318]/30">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <p class="text-sm font-bold text-text-primary">Varietas tidak ditemukan</p>
                                    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-text-secondary">
                                        Ubah kata kunci atau filter untuk melihat varietas lainnya, atau tambahkan varietas bibit baru.
                                    </p>
                                    <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                                        <a href="{{ route('admin.varieties.index') }}"
                                           class="inline-flex h-10 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-4 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft">
                                            Reset Filter
                                        </a>
                                        <a href="{{ route('admin.varieties.create') }}"
                                           class="inline-flex h-10 items-center justify-center rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover">
                                            Tambah Varietas
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if ($varieties->isNotEmpty())
            <p class="mt-3 px-1 text-xs text-text-secondary">
                Menampilkan {{ $varieties->count() }} dari {{ $totalVarieties }} varietas bibit.
            </p>
        @endif
    @else
        {{-- Tab Fase & Pupuk --}}
        @if (! $selectedPlant)
            <div class="mt-5 rounded-2xl border border-dashed border-[#D5DED8] bg-white px-6 py-14 text-center">
                <p class="text-sm font-bold text-text-primary">Belum ada tanaman induk</p>
                <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-text-secondary">
                    Tambahkan tanaman induk terlebih dahulu sebelum mengelola fase tumbuh dan jadwal pupuk.
                </p>
                <a href="{{ route('admin.plants.create') }}"
                   class="mt-5 inline-flex h-10 items-center justify-center rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover">
                    Tambah Tanaman Induk
                </a>
            </div>
        @else
            {{-- Pilih tanaman induk --}}
            <div class="mt-5 rounded-2xl border border-[#E2E8E4] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-5">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <p class="text-[13px] font-semibold text-text-primary">Pilih Tanaman Induk</p>
                        <div class="mt-2.5 flex flex-wrap gap-2" role="group" aria-label="Pilih tanaman induk untuk dikelola fasenya">
                            @foreach ($stagePlants as $stagePlant)
                                <a href="{{ route('admin.varieties.index', ['tab' => 'fase', 'tanaman' => $stagePlant->id]) }}"
                                   @class([
                                       'inline-flex h-10 items-center gap-2 rounded-full border px-3.5 text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40',
                                       'border-primary bg-primary text-white' => $selectedPlant->id === $stagePlant->id,
                                       'border-[#E2E8E4] bg-white text-text-primary hover:border-primary/40 hover:bg-primary-soft' => $selectedPlant->id !== $stagePlant->id,
                                   ])
                                   @if ($selectedPlant->id === $stagePlant->id) aria-current="true" @endif>
                                    <span>{{ $stagePlant->name }}</span>
                                    <span @class([
                                        'rounded-full px-1.5 py-0.5 text-[10px] font-bold leading-none',
                                        'bg-white/20 text-white' => $selectedPlant->id === $stagePlant->id,
                                        'bg-[#F1F4F2] text-text-secondary' => $selectedPlant->id !== $stagePlant->id,
                                    ])>{{ $stagePlant->stages->count() }} fase</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2.5 xl:justify-end">
                        <a href="{{ route('admin.varieties.create', ['tanaman' => $selectedPlant->id]) }}"
                           class="inline-flex h-11 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-4 text-sm font-semibold text-text-primary transition-colors hover:border-primary/40 hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            Tambah Varietas
                        </a>
                        <a href="{{ route('admin.varieties.stages.create', ['tanaman' => $selectedPlant->id]) }}"
                           class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                            </svg>
                            <span>Tambah Fase</span>
                        </a>
                    </div>
                </div>

                <p class="mt-4 rounded-xl bg-[#F7FAF8] px-3.5 py-2.5 text-xs leading-relaxed text-text-secondary">
                    Fase dan jadwal pupuk di bawah berlaku untuk seluruh varietas <span class="font-semibold text-text-primary">{{ $selectedPlant->name }}</span>.
                    Urutan serta rentang hari menjadi acuan linimasa di halaman detail tanaman dan Kalender Tanam publik. Durasi pada kalender otomatis diskalakan mengikuti total hari panen tiap varietas.
                </p>
            </div>

            @forelse ($selectedPlant->stages as $stage)
                <article class="mt-4 overflow-hidden rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_2px_rgba(16,24,20,0.03)]">
                    <div class="flex flex-col gap-4 p-5 sm:p-6 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-soft text-sm font-bold text-primary">
                                {{ $stage->stage_order }}
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-bold tracking-tight text-text-primary">{{ $stage->stage_name }}</h2>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $stageBadgeClasses[$stage->stage_key] ?? 'bg-[#F1F4F2] text-text-secondary' }}">
                                        {{ $stageKeyLabels[$stage->stage_key] ?? $stage->stage_key }}
                                    </span>
                                    <span class="text-xs font-semibold text-text-secondary">Hari {{ $stage->start_day }}–{{ $stage->end_day }}</span>
                                </div>
                                <p class="mt-2 max-w-3xl text-sm leading-relaxed text-text-secondary">{{ $stage->care_guide }}</p>

                                @if (! empty($stage->common_issues))
                                    <div class="mt-3">
                                        <p class="text-[11px] font-semibold uppercase tracking-wide text-text-secondary/80">Potensi hama &amp; penyakit</p>
                                        <ul class="mt-1 list-disc space-y-1 pl-4 text-xs leading-relaxed text-text-secondary">
                                            @foreach ($stage->common_issues as $issue)
                                                <li>{{ $issue }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex shrink-0 items-center gap-2 pl-[54px] lg:pl-0">
                            <a href="{{ route('admin.varieties.stages.edit', $stage) }}"
                               class="inline-flex h-9 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-3.5 text-xs font-semibold text-text-primary transition-colors hover:border-primary/40 hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                Edit Fase
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.varieties.stages.destroy', $stage) }}"
                                  onsubmit="return confirm('Hapus fase tumbuh ini? Jadwal pupuk pada fase ini ikut terhapus. Varietas pada tanaman ini akan memakai fase yang tersisa.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex h-9 items-center justify-center rounded-xl border border-[#F3C6C2] bg-white px-3.5 text-xs font-semibold text-[#B42318] transition-colors hover:border-[#B42318]/40 hover:bg-[#FEF3F2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B42318]/30">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="border-t border-[#EEF2EF] bg-[#FBFCFB] px-5 py-4 sm:px-6">
                        <p class="text-xs font-semibold text-text-secondary">Jadwal Pupuk ({{ $stage->fertilizers->count() }})</p>

                        @if ($stage->fertilizers->isEmpty())
                            <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                                Belum ada jadwal pupuk pada fase ini. Klik <span class="font-semibold text-text-primary">Edit Fase</span> untuk menambahkan jadwal, jenis, dan dosis pupuk.
                            </p>
                        @else
                            <ul class="mt-3 grid gap-2.5 lg:grid-cols-2">
                                @foreach ($stage->fertilizers as $fertilizer)
                                    <li class="rounded-xl border border-[#E2E8E4] bg-white px-3.5 py-3">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-[11px] font-semibold text-primary">
                                                Hari ke-{{ $fertilizer->trigger_day }}
                                            </span>
                                            <p class="text-sm font-semibold text-text-primary">{{ $fertilizer->fertilizer_name }}</p>
                                            <span @class([
                                                'inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold',
                                                'bg-accent-soft text-phase-panen-text' => $fertilizer->type === 'anorganik',
                                                'bg-primary-soft text-primary' => $fertilizer->type !== 'anorganik',
                                            ])>
                                                {{ \App\Models\StageFertilizer::TYPE_LABELS[$fertilizer->type] ?? $fertilizer->type }}
                                            </span>
                                        </div>
                                        <p class="mt-2 text-xs font-semibold text-text-primary">Dosis: <span class="font-medium">{{ $fertilizer->dosage }}</span></p>
                                        <p class="mt-1 text-xs leading-relaxed text-text-secondary">{{ $fertilizer->application_method }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @empty
                <div class="mt-4 rounded-2xl border border-dashed border-[#D5DED8] bg-white px-6 py-14 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-soft text-primary">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h13" />
                            <circle cx="18.5" cy="12" r="1.5" />
                        </svg>
                    </div>
                    <p class="mt-4 text-sm font-bold text-text-primary">Belum ada fase tumbuh untuk {{ $selectedPlant->name }}</p>
                    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-text-secondary">
                        Mulai dari fase persemaian hingga panen, lalu tambahkan jadwal pupuk pada tiap fase.
                    </p>
                    <a href="{{ route('admin.varieties.stages.create', ['tanaman' => $selectedPlant->id]) }}"
                       class="mt-5 inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Tambah Fase Pertama</span>
                    </a>
                </div>
            @endforelse
        @endif
    @endif
@endsection
