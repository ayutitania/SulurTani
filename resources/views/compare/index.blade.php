@extends('layouts.app')

@section('title', 'Bandingkan Bibit — Sulur Tani')
@section('meta_description', 'Bandingkan hingga 3 varietas bibit sayur dan buah Bali. Lihat estimasi hari panen, ketahanan hujan, kebutuhan air, dan estimasi hasil secara berdampingan.')

@section('content')
    <div x-data="comparePage({{ \Illuminate\Support\Js::from($pickerData) }})">
        <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <header class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-text-primary sm:text-[34px] sm:leading-tight">
                        Bandingkan Varietas Bibit
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-text-secondary sm:text-base">
                        Sejajarkan hingga 3 varietas untuk melihat kecepatan panen dan kecocokan iklim Bali.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button"
                            role="switch"
                            :aria-checked="onlyDifferent.toString()"
                            @click="onlyDifferent = ! onlyDifferent"
                            class="inline-flex items-center gap-2.5 rounded-xl border border-[#E2E8E4] bg-white px-4 py-2.5 text-sm font-medium text-text-primary transition-colors hover:bg-surface-bg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        <span class="flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full border-2 transition-colors"
                              :class="onlyDifferent ? 'border-primary bg-primary' : 'border-[#B9C6BE] bg-white'">
                            <span class="h-1.5 w-1.5 rounded-full bg-white transition-opacity"
                                  :class="onlyDifferent ? 'opacity-100' : 'opacity-0'"></span>
                        </span>
                        <span>Tampilkan hanya yang berbeda</span>
                    </button>

                    <a href="{{ route('compare.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                        Kosongkan Semua
                    </a>
                </div>
            </header>

            <section class="mt-6 rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6"
                     aria-labelledby="slot-heading">
                <div class="grid gap-5 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,2.5fr)] lg:items-center lg:gap-8">
                    <div>
                        <h2 id="slot-heading" class="text-lg font-bold tracking-tight text-text-primary">Slot Varietas</h2>
                        <p class="mt-1 text-sm text-text-secondary">Pilih tanaman induk lalu varietas bibitnya.</p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($slotStates as $index => $slot)
                            @php
                                $slotNumber = $index + 1;
                                $selectedVariety = $selectedVarieties->get($index);
                                $isFastestSlot = $selectedVariety
                                    && $fastestDay !== null
                                    && (int) $selectedVariety->days_to_harvest === $fastestDay;
                                $slotPlant = $plants->firstWhere('slug', $slot['plant']);
                                $usedElsewhere = collect($slotStates)
                                    ->except($index)
                                    ->pluck('variety')
                                    ->filter()
                                    ->all();
                            @endphp

                            <div @class([
                                'rounded-xl border p-4 transition-colors',
                                'border-primary bg-primary-soft' => $isFastestSlot,
                                'border-[#E2E8E4] bg-[#F8FAF7]' => ! $isFastestSlot,
                            ])>
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-semibold text-text-secondary">
                                        Bibit {{ $slotNumber }}
                                        @if ($slotNumber === 3)
                                            <span class="font-medium">(Opsional)</span>
                                        @endif
                                    </p>
                                    @if ($isFastestSlot)
                                        <span class="inline-flex items-center rounded-full bg-accent px-2.5 py-0.5 text-[11px] font-bold text-text-primary">
                                            Tercepat
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-2.5 space-y-2">
                                    <div>
                                        <label for="slot-plant-{{ $index }}" class="sr-only">Pilih tanaman induk bibit {{ $slotNumber }}</label>
                                        <div class="relative">
                                            <select id="slot-plant-{{ $index }}"
                                                    x-ref="plantSelect{{ $index }}"
                                                    @change="onPlantChange({{ $index }}, $event.target.value)"
                                                    class="h-10 w-full appearance-none rounded-lg border border-[#E2E8E4] bg-white pl-3 pr-8 text-sm text-text-primary focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                                <option value="">Pilih Tanaman Induk</option>
                                                @foreach ($plants as $plant)
                                                    <option value="{{ $plant->slug }}" @selected($slot['plant'] === $plant->slug)>
                                                        {{ $plant->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <svg class="pointer-events-none absolute right-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                                                 fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="slot-variety-{{ $index }}" class="sr-only">Pilih varietas bibit {{ $slotNumber }}</label>
                                        <div class="relative">
                                            <select id="slot-variety-{{ $index }}"
                                                    x-ref="varietySelect{{ $index }}"
                                                    @change="onVarietyChange({{ $index }}, $event.target.value)"
                                                    @disabled(! $slotPlant)
                                                    class="h-10 w-full appearance-none rounded-lg border border-[#E2E8E4] bg-white pl-3 pr-8 text-sm text-text-primary focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:cursor-not-allowed disabled:bg-[#F1F4F2] disabled:text-text-secondary">
                                                <option value="">Pilih Varietas</option>
                                                @if ($slotPlant)
                                                    @foreach ($slotPlant->varieties as $variety)
                                                        <option value="{{ $variety->slug }}"
                                                                @selected($slot['variety'] === $variety->slug)
                                                                @disabled(in_array($variety->slug, $usedElsewhere, true))>
                                                            {{ $variety->variety_name }} ({{ $variety->days_to_harvest }} hari)
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <svg class="pointer-events-none absolute right-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary"
                                                 fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            @if ($hasSelection)
                <div class="mt-6 overflow-hidden rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_2px_rgba(16,24,20,0.03)]">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] table-fixed border-collapse text-left">
                            <colgroup>
                                <col class="w-[24%]">
                                @foreach ($selectedVarieties as $_)
                                    <col>
                                @endforeach
                            </colgroup>

                            <thead>
                                <tr class="border-b border-[#E2E8E4]">
                                    <th scope="col" class="bg-[#F6F8F6] px-5 py-4 text-xs font-semibold text-text-secondary sm:px-6">
                                        Parameter
                                    </th>
                                    @foreach ($selectedVarieties as $variety)
                                        @php
                                            $isFastest = $fastestDay !== null && (int) $variety->days_to_harvest === $fastestDay;
                                        @endphp
                                        <th scope="col"
                                            @class([
                                                'px-5 py-4 text-base font-bold text-text-primary sm:px-6',
                                                'border-x-2 border-primary bg-primary-soft text-primary' => $isFastest,
                                                'bg-[#F6F8F6]' => ! $isFastest,
                                            ])>
                                            {{ $variety->variety_name }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($comparisonRows as $row)
                                    <tr @if (! $row['is_different']) x-show="! onlyDifferent" @endif
                                        class="border-b border-[#EEF2EF] last:border-b-0">
                                        <th scope="row" class="px-5 py-4 text-sm font-medium text-text-secondary sm:px-6">
                                            {{ $row['label'] }}
                                        </th>
                                        @foreach ($selectedVarieties as $variety)
                                            @php
                                                $isFastest = $fastestDay !== null && (int) $variety->days_to_harvest === $fastestDay;
                                                $value = $row['values'][$loop->index] ?? '—';
                                            @endphp
                                            <td @class([
                                                'px-5 py-4 align-middle text-sm leading-relaxed text-text-primary sm:px-6',
                                                'border-x-2 border-primary bg-primary-soft' => $isFastest,
                                            ])>
                                                <span class="inline-flex flex-wrap items-center gap-2">
                                                    <span @class(['font-medium' => $isFastest])>{{ $value }}</span>
                                                    @if ($row['key'] === 'days' && $isFastest)
                                                        <span class="inline-flex items-center rounded-full bg-accent px-2.5 py-0.5 text-[11px] font-bold text-text-primary">
                                                            Tercepat
                                                        </span>
                                                    @endif
                                                </span>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach

                                @if ($differentRowCount === 0)
                                    <tr x-show="onlyDifferent" x-cloak>
                                        <td colspan="{{ $selectedVarieties->count() + 1 }}"
                                            class="px-6 py-8 text-center text-sm leading-relaxed text-text-secondary">
                                            Semua parameter yang dibandingkan bernilai sama. Matikan opsi "Tampilkan hanya yang berbeda" untuk melihat seluruh parameter.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_2px_rgba(16,24,20,0.03)]">
                    <div class="grid min-w-[760px] items-stretch"
                         style="grid-template-columns: 24% repeat({{ $selectedVarieties->count() }}, minmax(0, 1fr));">
                        <p class="px-5 py-5 text-sm font-medium text-text-secondary sm:px-6">Aksi Lanjutan</p>

                        @foreach ($selectedVarieties as $variety)
                            @php
                                $isFastest = $fastestDay !== null && (int) $variety->days_to_harvest === $fastestDay;
                            @endphp
                            <div class="flex flex-col items-stretch justify-center gap-2 px-5 py-4 sm:px-6">
                                <a href="{{ route('calendar.index', ['varietas' => $variety->slug]) }}"
                                   @class([
                                       'inline-flex w-full items-center justify-center rounded-xl px-4 py-2.5 text-center text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40',
                                       'bg-primary text-white hover:bg-primary-hover' => $isFastest,
                                       'border border-[#E2E8E4] bg-white text-text-primary hover:bg-primary-soft' => ! $isFastest,
                                   ])>
                                    Jadwalkan di Kalender
                                </a>
                                <a href="{{ route('plants.show', ['plant' => $variety->plant->slug, 'varietas' => $variety->slug]) }}"
                                   class="text-center text-sm font-medium text-primary transition-colors hover:text-primary-hover hover:underline">
                                    Lihat Linimasa Lengkap
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-[#CBD5CE] bg-white px-5 py-10 text-center sm:px-8 sm:py-12">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-primary-soft text-primary">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8M8 12h8M8 17h5" />
                            <rect x="3.5" y="3.5" width="17" height="17" rx="3" />
                        </svg>
                    </span>
                    <h2 class="mt-4 text-lg font-bold tracking-tight text-text-primary">Belum ada varietas yang dipilih</h2>
                    <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-text-secondary">
                        Gunakan slot di atas untuk memilih tanaman induk lalu varietas bibitnya (hingga 3 varietas), atau mulai cepat dengan salah satu preset berikut.
                    </p>

                    <div class="mx-auto mt-7 grid max-w-4xl gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($presets as $preset)
                            <a href="{{ $preset['url'] }}"
                               class="group flex flex-col items-start rounded-xl border border-[#E2E8E4] bg-surface-bg/60 px-4 py-3.5 text-left transition-colors hover:border-primary/40 hover:bg-primary-soft/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                <span class="text-sm font-semibold leading-snug text-text-primary group-hover:text-primary">
                                    {{ $preset['label'] }}
                                </span>
                                <span class="mt-1 text-xs text-text-secondary">{{ $preset['meta'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.comparePage = function (config) {
            return {
                onlyDifferent: false,
                plants: config.plants,
                slots: config.slots,
                compareUrl: config.compareUrl,

                selectedSlugsExcept(index) {
                    return this.slots
                        .filter((slot, slotIndex) => slotIndex !== index && slot.variety)
                        .map((slot) => slot.variety);
                },

                rebuildVarietySelect(index, plantSlug) {
                    const select = this.$refs['varietySelect' + index];

                    if (! select) {
                        return;
                    }

                    const plant = this.plants.find((item) => item.slug === plantSlug);
                    const used = this.selectedSlugsExcept(index);

                    select.innerHTML = '';
                    select.add(new Option('Pilih Varietas', ''));
                    select.disabled = ! plant;

                    if (plant) {
                        plant.varieties.forEach((variety) => {
                            const option = new Option(`${variety.name} (${variety.days} hari)`, variety.slug);
                            option.disabled = used.includes(variety.slug);
                            select.add(option);
                        });
                    }

                    select.value = '';
                },

                onPlantChange(index, plantSlug) {
                    this.slots[index].plant = plantSlug || '';
                    this.slots[index].variety = '';
                    this.rebuildVarietySelect(index, plantSlug);

                    if (! plantSlug) {
                        this.goToCompare();
                    }
                },

                onVarietyChange(index, varietySlug) {
                    this.slots[index].variety = varietySlug || '';
                    this.goToCompare();
                },

                goToCompare() {
                    const ids = this.slots.map((slot) => slot.variety).filter(Boolean);

                    window.location.href = ids.length
                        ? `${this.compareUrl}?ids=${ids.map(encodeURIComponent).join(',')}`
                        : this.compareUrl;
                },
            };
        };
    </script>
@endpush
