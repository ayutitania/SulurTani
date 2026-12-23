@extends('layouts.admin')

@section('title', 'Pengaturan Musim - Admin Sulur Tani')
@section('breadcrumb', 'Pengaturan Musim')

@section('content')
    @php
        $currentMonthLabel = \App\Models\SeasonSetting::MONTH_LABELS[(int) now()->month] ?? '';
        $errorsFor = fn (string $prefix): array => collect($errors->get($prefix))
            ->merge(collect($errors->get($prefix.'.*'))->flatten())
            ->unique()
            ->values()
            ->all();
        $dryErrors = $errorsFor('dry_months');
        $rainyErrors = $errorsFor('rainy_months');
        $textInputClass = fn (string $field): string => 'h-12 w-full rounded-xl border bg-white px-3.5 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 '
            .($errors->has($field)
                ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15'
                : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20');
        $textareaClass = fn (string $field): string => 'w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 '
            .($errors->has($field)
                ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15'
                : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20');
    @endphp

    <div class="mx-auto max-w-6xl">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">Pengaturan Periode Musim Bali</h1>
            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-text-secondary">
                Konfigurasi global rentang bulan untuk Musim Kemarau dan Musim Hujan berdasarkan pembaruan klimatologi BMKG Bali.
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 flex items-start gap-3 rounded-2xl border border-[#FCA5A5]/50 bg-[#FEE2E2] px-4 py-3.5 text-sm font-medium text-[#991B1B]">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01" />
                </svg>
                <span>Terdapat {{ $errors->count() }} kesalahan pada pengaturan musim. Periksa bagian yang ditandai di bawah.</span>
            </div>
        @endif

        {{-- Info kategori musim --}}
        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-[#F3E3C2] bg-accent-soft px-4 py-3.5 text-sm leading-relaxed text-text-primary sm:px-5">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-phase-panen-text" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <rect x="5" y="10.5" width="14" height="9.5" rx="2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 10.5V8a3.5 3.5 0 0 1 7 0v2.5M12 14.5v2" />
            </svg>
            <p>
                Kategori musim dikunci tetap pada 3 kategori standar
                (<span class="font-semibold">Kemarau, Hujan,</span> dan <span class="font-semibold">Sepanjang Tahun</span>)
                agar struktur kalender pengguna tetap konsisten.
            </p>
        </div>

        <form method="POST"
              action="{{ route('admin.seasons.update') }}"
              class="mt-5 space-y-5"
              novalidate
              x-data="seasonSettingsPage({{ Js::from($formState) }})">
            @csrf
            @method('PUT')

            {{-- Blok bulan musim --}}
            <div class="grid gap-5 lg:grid-cols-2">
                {{-- Blok 1 — Musim Kemarau --}}
                <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6" aria-labelledby="dry-months-heading">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E0F2FE] text-[#075985]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <circle cx="12" cy="12" r="4" />
                                    <path stroke-linecap="round" d="M12 2.75v2M12 19.25v2M4.75 12h-2M21.25 12h-2M5.4 5.4l1.4 1.4M17.2 17.2l1.4 1.4M18.6 5.4l-1.4 1.4M6.8 17.2 5.4 18.6" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h2 id="dry-months-heading" class="text-base font-bold tracking-tight text-text-primary">Blok 1 — Musim Kemarau</h2>
                                <p class="mt-1 text-sm text-text-secondary">
                                    Rentang: <span class="font-medium text-text-primary" x-text="dryRangeLabel">{{ $season->monthRangeLabel($season->monthsFor('kemarau')) }}</span>
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-full bg-[#E0F2FE] px-3 py-1 text-xs font-semibold text-[#075985]" x-text="dryCountLabel">{{ $season->monthCountLabel($season->monthsFor('kemarau')) }}</span>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-2.5">
                        <template x-for="month in months" :key="month.value">
                            <label class="block cursor-pointer">
                                <input type="checkbox"
                                       name="dry_months[]"
                                       :value="month.value"
                                       :checked="isDry(month.value)"
                                       @change="toggleDry(month.value, $event.target.checked)"
                                       class="peer sr-only">
                                <span class="flex h-11 items-center justify-center rounded-xl border text-sm transition-colors peer-focus-visible:ring-2 peer-focus-visible:ring-primary/40 peer-focus-visible:ring-offset-1"
                                      :class="isDry(month.value)
                                          ? 'border-[#7DD3FC] bg-[#E0F2FE] font-semibold text-[#075985]'
                                          : 'border-[#E2E8E4] bg-[#F8FAF9] text-text-secondary hover:border-[#7DD3FC] hover:bg-[#F2FAFF]'"
                                      x-text="month.label"></span>
                            </label>
                        </template>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-text-secondary">
                        Bulan yang dipilih di sini otomatis dikeluarkan dari Musim Hujan agar tidak tumpang tindih.
                    </p>

                    @if ($dryErrors !== [])
                        <div class="mt-3 space-y-1" role="alert">
                            @foreach (array_unique($dryErrors) as $message)
                                <p class="text-xs font-medium text-[#B42318]">{{ $message }}</p>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Blok 2 — Musim Hujan --}}
                <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6" aria-labelledby="rainy-months-heading">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FEE2E2] text-[#991B1B]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 15.5a4 4 0 0 1-.4-8 5.5 5.5 0 0 1 10.6 1.2A3.4 3.4 0 0 1 17 15.5H7Z" />
                                    <path stroke-linecap="round" d="M8.5 18.5 8 20m4-1.5-.5 1.5m4-1.5-.5 1.5" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h2 id="rainy-months-heading" class="text-base font-bold tracking-tight text-text-primary">Blok 2 — Musim Hujan</h2>
                                <p class="mt-1 text-sm text-text-secondary">
                                    Rentang: <span class="font-medium text-text-primary" x-text="rainyRangeLabel">{{ $season->monthRangeLabel($season->monthsFor('hujan')) }}</span>
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-full bg-[#FEE2E2] px-3 py-1 text-xs font-semibold text-[#991B1B]" x-text="rainyCountLabel">{{ $season->monthCountLabel($season->monthsFor('hujan')) }}</span>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-2.5">
                        <template x-for="month in months" :key="month.value">
                            <label class="block cursor-pointer">
                                <input type="checkbox"
                                       name="rainy_months[]"
                                       :value="month.value"
                                       :checked="isRainy(month.value)"
                                       @change="toggleRainy(month.value, $event.target.checked)"
                                       class="peer sr-only">
                                <span class="flex h-11 items-center justify-center rounded-xl border text-sm transition-colors peer-focus-visible:ring-2 peer-focus-visible:ring-primary/40 peer-focus-visible:ring-offset-1"
                                      :class="isRainy(month.value)
                                          ? 'border-[#F87171] bg-[#FEE2E2] font-semibold text-[#991B1B]'
                                          : 'border-[#E2E8E4] bg-[#F8FAF9] text-text-secondary hover:border-[#F87171] hover:bg-[#FFF6F6]'"
                                      x-text="month.label"></span>
                            </label>
                        </template>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-text-secondary">
                        Bulan yang dipilih di sini otomatis dikeluarkan dari Musim Kemarau agar tidak tumpang tindih.
                    </p>

                    @if ($rainyErrors !== [])
                        <div class="mt-3 space-y-1" role="alert">
                            @foreach (array_unique($rainyErrors) as $message)
                                <p class="text-xs font-medium text-[#B42318]">{{ $message }}</p>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            {{-- Deteksi otomatis & musim manual --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6" aria-labelledby="season-mode-heading">
                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <h2 id="season-mode-heading" class="text-base font-bold tracking-tight text-text-primary">Mode Deteksi Musim</h2>
                        <p class="mt-1 text-sm leading-relaxed text-text-secondary">
                            Saat aktif, musim ditentukan otomatis dari bulan berjalan sesuai rentang bulan di atas.
                        </p>

                        <label for="auto_detect" class="mt-4 inline-flex cursor-pointer items-center gap-3">
                            <input type="hidden" name="auto_detect" value="0">
                            <input id="auto_detect" type="checkbox" name="auto_detect" value="1" x-model="autoDetect" class="peer sr-only">
                            <span class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors peer-focus-visible:ring-2 peer-focus-visible:ring-primary/40 peer-focus-visible:ring-offset-2"
                                  :class="autoDetect ? 'bg-primary' : 'bg-[#C7D2CB]'">
                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform"
                                      :class="autoDetect ? 'translate-x-[22px]' : 'translate-x-0.5'"></span>
                            </span>
                            <span class="text-sm font-semibold text-text-primary">Deteksi otomatis berdasarkan bulan berjalan</span>
                        </label>

                        <div class="mt-4 rounded-xl border border-[#EEF2EF] bg-[#F7FAF8] px-4 py-3.5">
                            <p class="text-xs font-medium text-text-secondary">
                                Pratinjau musim aktif saat ini ({{ $currentMonthLabel }})
                            </p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
                                      :class="activeSeasonPreview === 'hujan' ? 'bg-[#FEE2E2] text-[#991B1B]' : 'bg-[#E0F2FE] text-[#075985]'"
                                      x-text="activeSeasonPreviewLabel">{{ $activeSeasonLabel }}</span>
                                <span class="text-xs text-text-secondary" x-text="autoDetect ? 'Mengikuti bulan berjalan' : 'Mengikuti pilihan musim manual'">
                                    {{ $season->auto_detect ? 'Mengikuti bulan berjalan' : 'Mengikuti pilihan musim manual' }}
                                </span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-text-secondary">
                                Pratinjau mengikuti perubahan formulir sebelum disimpan.
                            </p>
                        </div>

                        @error('auto_detect')
                            <p class="mt-2 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <h3 class="text-base font-bold tracking-tight text-text-primary">Pilihan Musim Manual</h3>
                        <p class="mt-1 text-sm leading-relaxed text-text-secondary">
                            Dipakai saat deteksi otomatis dinonaktifkan, atau ketika bulan berjalan berada di luar kedua rentang musim.
                        </p>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <label class="cursor-pointer rounded-xl border p-4 transition-colors has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary/40"
                                   :class="currentSeason === 'hujan' ? 'border-[#F87171] bg-[#FEE2E2] ring-2 ring-[#991B1B]/10' : 'border-[#E2E8E4] bg-white hover:border-[#F87171]/60'">
                                <input type="radio" name="current_season" value="hujan" x-model="currentSeason" class="sr-only" @checked(old('current_season', $season->current_season) === 'hujan')>
                                <span class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/70 text-[#991B1B]">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 15.5a4 4 0 0 1-.4-8 5.5 5.5 0 0 1 10.6 1.2A3.4 3.4 0 0 1 17 15.5H7Z" />
                                            <path stroke-linecap="round" d="M8.5 18.5 8 20m4-1.5-.5 1.5m4-1.5-.5 1.5" />
                                        </svg>
                                    </span>
                                    <span class="text-sm font-bold" :class="currentSeason === 'hujan' ? 'text-[#991B1B]' : 'text-text-primary'">Musim Hujan</span>
                                </span>
                                <span class="mt-2 block text-xs leading-relaxed" :class="currentSeason === 'hujan' ? 'text-[#991B1B]/80' : 'text-text-secondary'">
                                    Curah hujan tinggi, utamakan drainase dan varietas tahan lembap.
                                </span>
                            </label>

                            <label class="cursor-pointer rounded-xl border p-4 transition-colors has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary/40"
                                   :class="currentSeason === 'kemarau' ? 'border-[#7DD3FC] bg-[#E0F2FE] ring-2 ring-[#075985]/10' : 'border-[#E2E8E4] bg-white hover:border-[#7DD3FC]'">
                                <input type="radio" name="current_season" value="kemarau" x-model="currentSeason" class="sr-only" @checked(old('current_season', $season->current_season) === 'kemarau')>
                                <span class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/70 text-[#075985]">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                            <circle cx="12" cy="12" r="4" />
                                            <path stroke-linecap="round" d="M12 2.75v2M12 19.25v2M4.75 12h-2M21.25 12h-2M5.4 5.4l1.4 1.4M17.2 17.2l1.4 1.4M18.6 5.4l-1.4 1.4M6.8 17.2 5.4 18.6" />
                                        </svg>
                                    </span>
                                    <span class="text-sm font-bold" :class="currentSeason === 'kemarau' ? 'text-[#075985]' : 'text-text-primary'">Musim Kemarau</span>
                                </span>
                                <span class="mt-2 block text-xs leading-relaxed" :class="currentSeason === 'kemarau' ? 'text-[#075985]/80' : 'text-text-secondary'">
                                    Curah hujan rendah, perbanyak penyiraman dan gunakan mulsa.
                                </span>
                            </label>
                        </div>

                        @error('current_season')
                            <p class="mt-2 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Pesan rekomendasi musim --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6" aria-labelledby="season-messages-heading">
                <h2 id="season-messages-heading" class="text-base font-bold tracking-tight text-text-primary">Pesan Rekomendasi Musim</h2>
                <p class="mt-1 text-sm text-text-secondary">
                    Pesan ini tampil di banner Beranda dan analisis musim Kalender Tanam publik.
                </p>

                <div class="mt-4 grid gap-4 lg:grid-cols-2">
                    <div>
                        <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                            <label for="rainy_message" class="text-[13px] font-semibold text-text-primary">Pesan Musim Hujan <span class="text-[#B42318]">*</span></label>
                            <span class="text-[11px] font-semibold text-[#991B1B]" x-text="'Rentang: ' + rainyRangeLabel">{{ $season->monthRangeLabel($season->monthsFor('hujan')) }}</span>
                        </div>
                        <textarea id="rainy_message" name="rainy_message" rows="4" required maxlength="2000"
                                  placeholder="Tuliskan rekomendasi bertanam saat Musim Hujan..."
                                  class="{{ $textareaClass('rainy_message') }}"
                                  aria-invalid="{{ $errors->has('rainy_message') ? 'true' : 'false' }}">{{ old('rainy_message', $formState['rainyMessage']) }}</textarea>
                        @error('rainy_message')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-1.5 flex flex-wrap items-center justify-between gap-2">
                            <label for="dry_message" class="text-[13px] font-semibold text-text-primary">Pesan Musim Kemarau <span class="text-[#B42318]">*</span></label>
                            <span class="text-[11px] font-semibold text-[#075985]" x-text="'Rentang: ' + dryRangeLabel">{{ $season->monthRangeLabel($season->monthsFor('kemarau')) }}</span>
                        </div>
                        <textarea id="dry_message" name="dry_message" rows="4" required maxlength="2000"
                                  placeholder="Tuliskan rekomendasi bertanam saat Musim Kemarau..."
                                  class="{{ $textareaClass('dry_message') }}"
                                  aria-invalid="{{ $errors->has('dry_message') ? 'true' : 'false' }}">{{ old('dry_message', $formState['dryMessage']) }}</textarea>
                        @error('dry_message')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Catatan referensi & simpan --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end">
                    <div class="min-w-0 flex-1">
                        <label for="reference_note" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Catatan Referensi Klimatologi</label>
                        <input id="reference_note"
                               name="reference_note"
                               type="text"
                               value="{{ old('reference_note', $formState['referenceNote']) }}"
                               maxlength="255"
                               placeholder="Contoh: Acuan Klimatologi BMKG Bali 2026"
                               class="{{ $textInputClass('reference_note') }}"
                               aria-invalid="{{ $errors->has('reference_note') ? 'true' : 'false' }}">
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">
                            Tampil sebagai lencana acuan periode musim di Dashboard dan ringkasan Beranda.
                        </p>
                        @error('reference_note')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-6 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2">
                        <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13H5V4Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 4v5h7V4M8 20v-6h8v6" />
                        </svg>
                        <span>Simpan Perubahan Musim</span>
                    </button>
                </div>

                <p class="mt-4 border-t border-[#EEF2EF] pt-4 text-xs leading-relaxed text-text-secondary">
                    Perubahan periode musim, mode deteksi, dan pesan rekomendasi langsung berlaku pada Beranda serta Kalender Tanam publik setelah disimpan.
                </p>
            </section>
        </form>
    </div>
@endsection
