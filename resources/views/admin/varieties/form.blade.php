@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah').' Varietas - Admin Sulur Tani')
@section('breadcrumb', ($isEdit ? 'Edit' : 'Tambah').' Varietas Bibit')

@section('content')
    @php
        $inputClass = fn (string $field): string => 'h-11 w-full rounded-xl border bg-white px-3.5 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 '
            .($errors->has($field)
                ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15'
                : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20');
        $selectClass = fn (string $field): string => $inputClass($field).' appearance-none pr-10';
    @endphp

    <div class="mx-auto max-w-4xl">
        <a href="{{ route('admin.varieties.index') }}"
           class="mb-3 inline-flex items-center gap-1.5 text-xs font-semibold text-text-secondary transition-colors hover:text-primary">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" />
            </svg>
            <span>Kembali ke Varietas &amp; Fase Tumbuh</span>
        </a>

        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">
                {{ $isEdit ? 'Edit Varietas Bibit' : 'Tambah Varietas Bibit' }}
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                {{ $isEdit
                    ? 'Perbarui data varietas bibit. Slug dibuat ulang otomatis bila nama varietas berubah.'
                    : 'Lengkapi data varietas bibit. Slug akan dibuat otomatis dan unik dari nama varietas.' }}
            </p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mt-5 flex items-start gap-3 rounded-2xl border border-[#FCA5A5]/50 bg-[#FEE2E2] px-4 py-3.5 text-sm font-medium text-[#991B1B]">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4.5m0 3.5h.01" />
                </svg>
                <span>Terdapat {{ $errors->count() }} kesalahan pada formulir. Periksa kolom yang ditandai di bawah.</span>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('admin.varieties.update', $variety) : route('admin.varieties.store') }}"
              class="mt-5 space-y-5"
              novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            {{-- Informasi utama --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-text-primary">Identitas Varietas</h2>
                    @if ($isEdit)
                        <span class="rounded-full bg-[#F1F4F2] px-3 py-1 text-[11px] font-medium text-text-secondary">
                            Slug: <span class="font-semibold text-text-primary">{{ $variety->slug }}</span>
                        </span>
                    @endif
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="plant_id" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Tanaman Induk <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <select id="plant_id" name="plant_id" required class="{{ $selectClass('plant_id') }}" aria-invalid="{{ $errors->has('plant_id') ? 'true' : 'false' }}">
                                <option value="">Pilih tanaman induk</option>
                                @foreach ($plants as $plantOption)
                                    <option value="{{ $plantOption->id }}" @selected((string) old('plant_id', $variety->plant_id) === (string) $plantOption->id)>
                                        {{ $plantOption->name }}
                                    </option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                        @error('plant_id')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="variety_name" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Nama Varietas Bibit <span class="text-[#B42318]">*</span></label>
                        <input id="variety_name" name="variety_name" type="text" value="{{ old('variety_name', $variety->variety_name) }}" required maxlength="255"
                               placeholder="Contoh: Cabai Rawit Merah"
                               class="{{ $inputClass('variety_name') }}"
                               aria-invalid="{{ $errors->has('variety_name') ? 'true' : 'false' }}">
                        @error('variety_name')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="days_to_harvest" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Estimasi Hari Panen <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <input id="days_to_harvest" name="days_to_harvest" type="number" min="1" max="730" step="1"
                                   value="{{ old('days_to_harvest', $variety->days_to_harvest) }}" required
                                   placeholder="Contoh: 85"
                                   class="{{ $inputClass('days_to_harvest') }} pr-16"
                                   aria-invalid="{{ $errors->has('days_to_harvest') ? 'true' : 'false' }}">
                            <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-text-secondary">hari</span>
                        </div>
                        @error('days_to_harvest')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="yield_estimate" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Estimasi Hasil Panen <span class="text-[#B42318]">*</span></label>
                        <input id="yield_estimate" name="yield_estimate" type="text" value="{{ old('yield_estimate', $variety->yield_estimate) }}" required maxlength="100"
                               list="yield-options"
                               placeholder="Contoh: 8–12 ton/ha"
                               class="{{ $inputClass('yield_estimate') }}"
                               aria-invalid="{{ $errors->has('yield_estimate') ? 'true' : 'false' }}">
                        <datalist id="yield-options">
                            @foreach ($yieldOptions as $option)
                                <option value="{{ $option }}"></option>
                            @endforeach
                        </datalist>
                        @error('yield_estimate')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Karakteristik agronomi --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <h2 class="text-base font-bold text-text-primary">Karakteristik Budidaya</h2>
                <p class="mt-1 text-sm text-text-secondary">
                    Nilai di bawah dipakai untuk perbandingan bibit di halaman Bandingkan Bibit dan analisis Kalender Tanam.
                </p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="water_need" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Kebutuhan Air <span class="text-[#B42318]">*</span></label>
                        <input id="water_need" name="water_need" type="text" value="{{ old('water_need', $variety->water_need) }}" required maxlength="100"
                               list="water-options"
                               placeholder="Contoh: Sedang"
                               class="{{ $inputClass('water_need') }}"
                               aria-invalid="{{ $errors->has('water_need') ? 'true' : 'false' }}">
                        <datalist id="water-options">
                            @foreach ($waterOptions as $option)
                                <option value="{{ $option }}"></option>
                            @endforeach
                        </datalist>
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">Awali dengan Rendah, Sedang, atau Tinggi.</p>
                        @error('water_need')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rain_tolerance" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Ketahanan Hujan <span class="text-[#B42318]">*</span></label>
                        <input id="rain_tolerance" name="rain_tolerance" type="text" value="{{ old('rain_tolerance', $variety->rain_tolerance) }}" required maxlength="150"
                               list="rain-options"
                               placeholder="Contoh: Sedang (perlu bedengan tinggi)"
                               class="{{ $inputClass('rain_tolerance') }}"
                               aria-invalid="{{ $errors->has('rain_tolerance') ? 'true' : 'false' }}">
                        <datalist id="rain-options">
                            @foreach ($rainOptions as $option)
                                <option value="{{ $option }}"></option>
                            @endforeach
                        </datalist>
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">Awali dengan Baik, Sedang, atau Rendah agar mudah dianalisis di kalender.</p>
                        @error('rain_tolerance')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="difficulty" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Tingkat Kesulitan <span class="text-[#B42318]">*</span></label>
                        <input id="difficulty" name="difficulty" type="text" value="{{ old('difficulty', $variety->difficulty) }}" required maxlength="50"
                               list="difficulty-options"
                               placeholder="Contoh: Sedang"
                               class="{{ $inputClass('difficulty') }}"
                               aria-invalid="{{ $errors->has('difficulty') ? 'true' : 'false' }}">
                        <datalist id="difficulty-options">
                            @foreach ($difficultyOptions as $option)
                                <option value="{{ $option }}"></option>
                            @endforeach
                        </datalist>
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">Gunakan Mudah, Sedang, atau Sulit.</p>
                        @error('difficulty')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Kelebihan & kekurangan --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <h2 class="text-base font-bold text-text-primary">Kelebihan &amp; Kekurangan</h2>
                <div class="mt-4 grid gap-4 lg:grid-cols-2">
                    <div>
                        <label for="pros" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Kelebihan Varietas <span class="text-[#B42318]">*</span></label>
                        <textarea id="pros" name="pros" rows="4" required maxlength="2000"
                                  placeholder="Tuliskan keunggulan varietas ini..."
                                  class="w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 {{ $errors->has('pros') ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' }}"
                                  aria-invalid="{{ $errors->has('pros') ? 'true' : 'false' }}">{{ old('pros', $variety->pros) }}</textarea>
                        @error('pros')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cons" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Kekurangan Varietas <span class="text-[#B42318]">*</span></label>
                        <textarea id="cons" name="cons" rows="4" required maxlength="2000"
                                  placeholder="Tuliskan hal yang perlu diwaspadai dari varietas ini..."
                                  class="w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 {{ $errors->has('cons') ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' }}"
                                  aria-invalid="{{ $errors->has('cons') ? 'true' : 'false' }}">{{ old('cons', $variety->cons) }}</textarea>
                        @error('cons')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.varieties.index') }}"
                   class="inline-flex h-11 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-5 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12.5 9.5 17 19 7.5" />
                    </svg>
                    <span>{{ $isEdit ? 'Perbarui Varietas' : 'Simpan Varietas' }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection
