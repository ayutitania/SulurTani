@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah').' Fase Tumbuh - Admin Sulur Tani')
@section('breadcrumb', ($isEdit ? 'Edit' : 'Tambah').' Fase Tumbuh')

@section('content')
    @php
        $inputClass = fn (string $field): string => 'h-11 w-full rounded-xl border bg-white px-3.5 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 '
            .($errors->has($field)
                ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15'
                : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20');
        $selectClass = fn (string $field): string => $inputClass($field).' appearance-none pr-10';
        $fertilizerErrors = collect($errors->getMessages())
            ->filter(fn (array $messages, string $key): bool => str_starts_with($key, 'fertilizers'))
            ->flatten()
            ->values();
        $backUrl = route('admin.varieties.index', ['tab' => 'fase', 'tanaman' => $stage->plant_id]);
    @endphp

    <div class="mx-auto max-w-4xl">
        <a href="{{ $backUrl }}"
           class="mb-3 inline-flex items-center gap-1.5 text-xs font-semibold text-text-secondary transition-colors hover:text-primary">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" />
            </svg>
            <span>Kembali ke Fase &amp; Pupuk</span>
        </a>

        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">
                {{ $isEdit ? 'Edit Fase Tumbuh' : 'Tambah Fase Tumbuh' }}
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                {{ $isEdit
                    ? 'Perbarui rentang hari, panduan perawatan, dan jadwal pupuk fase ini. ID pupuk yang dipertahankan tetap sama agar centang tugas di kalender pengguna tidak hilang.'
                    : 'Lengkapi urutan fase, rentang hari, panduan perawatan, serta jadwal pupuk yang perlu dilakukan pada fase ini.' }}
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
              action="{{ $isEdit ? route('admin.varieties.stages.update', $stage) : route('admin.varieties.stages.store') }}"
              class="mt-5 space-y-5"
              novalidate
              x-data="stageForm({{ Js::from(['fertilizers' => $fertilizers]) }})">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            {{-- Informasi fase --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <h2 class="text-base font-bold text-text-primary">Informasi Fase</h2>
                <p class="mt-1 text-sm text-text-secondary">
                    Hari dihitung sejak tanggal tanam. Rentang hari menjadi acuan linimasa fase pada detail tanaman dan Kalender Tanam publik.
                </p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="plant_id" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Tanaman Induk <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <select id="plant_id" name="plant_id" required class="{{ $selectClass('plant_id') }}" aria-invalid="{{ $errors->has('plant_id') ? 'true' : 'false' }}">
                                @foreach ($plants as $plantOption)
                                    <option value="{{ $plantOption->id }}" @selected((string) old('plant_id', $stage->plant_id) === (string) $plantOption->id)>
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

                    <div>
                        <label for="stage_order" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Urutan Fase <span class="text-[#B42318]">*</span></label>
                        <input id="stage_order" name="stage_order" type="number" min="1" max="20" step="1"
                               value="{{ old('stage_order', $stage->stage_order) }}" required
                               placeholder="Contoh: 1"
                               class="{{ $inputClass('stage_order') }}"
                               aria-invalid="{{ $errors->has('stage_order') ? 'true' : 'false' }}">
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">Urutan unik per tanaman induk (1 = fase paling awal).</p>
                        @error('stage_order')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stage_key" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Jenis Fase <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <select id="stage_key" name="stage_key" required class="{{ $selectClass('stage_key') }}" aria-invalid="{{ $errors->has('stage_key') ? 'true' : 'false' }}">
                                @foreach ($stageKeyLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('stage_key', $stage->stage_key) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">Jenis fase dipakai untuk warna penanda pada kalender.</p>
                        @error('stage_key')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="stage_name" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Nama Fase <span class="text-[#B42318]">*</span></label>
                        <input id="stage_name" name="stage_name" type="text" value="{{ old('stage_name', $stage->stage_name) }}" required maxlength="255"
                               placeholder="Contoh: Persemaian"
                               class="{{ $inputClass('stage_name') }}"
                               aria-invalid="{{ $errors->has('stage_name') ? 'true' : 'false' }}">
                        @error('stage_name')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_day" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Hari Mulai <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <input id="start_day" name="start_day" type="number" min="1" max="730" step="1"
                                   value="{{ old('start_day', $stage->start_day) }}" required
                                   placeholder="Contoh: 1"
                                   class="{{ $inputClass('start_day') }} pr-16"
                                   aria-invalid="{{ $errors->has('start_day') ? 'true' : 'false' }}">
                            <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-text-secondary">hari</span>
                        </div>
                        @error('start_day')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_day" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Hari Selesai <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <input id="end_day" name="end_day" type="number" min="1" max="730" step="1"
                                   value="{{ old('end_day', $stage->end_day) }}" required
                                   placeholder="Contoh: 14"
                                   class="{{ $inputClass('end_day') }} pr-16"
                                   aria-invalid="{{ $errors->has('end_day') ? 'true' : 'false' }}">
                            <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-text-secondary">hari</span>
                        </div>
                        @error('end_day')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Panduan & potensi hama --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <h2 class="text-base font-bold text-text-primary">Panduan &amp; Potensi Hama</h2>

                <div class="mt-4 grid gap-4">
                    <div>
                        <label for="care_guide" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Panduan Perawatan <span class="text-[#B42318]">*</span></label>
                        <textarea id="care_guide" name="care_guide" rows="3" required maxlength="2000"
                                  placeholder="Jelaskan perawatan utama yang perlu dilakukan pada fase ini..."
                                  class="w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 {{ $errors->has('care_guide') ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' }}"
                                  aria-invalid="{{ $errors->has('care_guide') ? 'true' : 'false' }}">{{ old('care_guide', $stage->care_guide) }}</textarea>
                        @error('care_guide')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="common_issues_text" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Potensi Hama &amp; Penyakit</label>
                        <textarea id="common_issues_text" name="common_issues_text" rows="4" maxlength="2000"
                                  placeholder="Tulis satu hama atau penyakit per baris,&#10;contoh:&#10;Layu bakteri&#10;Thrips"
                                  class="w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 {{ $errors->has('common_issues_text') ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' }}"
                                  aria-invalid="{{ $errors->has('common_issues_text') ? 'true' : 'false' }}">{{ $commonIssuesText }}</textarea>
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">Tulis satu potensi hama atau penyakit per baris. Baris kosong akan diabaikan.</p>
                        @error('common_issues_text')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Jadwal pupuk --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-text-primary">Jadwal Pupuk</h2>
                        <p class="mt-1 text-sm text-text-secondary">
                            Tambahkan pupuk yang diberikan pada fase ini. Hari pemicu dihitung sejak tanggal tanam.
                        </p>
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-full bg-primary-soft px-3 py-1 text-xs font-semibold text-primary"
                          x-text="fertilizerCountLabel">{{ count($fertilizers) }} jadwal pupuk</span>
                </div>

                @if ($fertilizerErrors->isNotEmpty())
                    <div role="alert" class="mt-4 rounded-xl border border-[#FCA5A5]/50 bg-[#FEE2E2] px-4 py-3 text-sm text-[#991B1B]">
                        <p class="font-semibold">Periksa kembali jadwal pupuk berikut:</p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs font-medium leading-relaxed">
                            @foreach ($fertilizerErrors as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-4 space-y-3">
                    <div x-show="fertilizers.length === 0"
                         class="rounded-xl border border-dashed border-[#D5DED8] bg-[#FBFCFB] px-4 py-6 text-center">
                        <p class="text-sm font-semibold text-text-primary">Belum ada jadwal pupuk</p>
                        <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-text-secondary">
                            Fase tetap bisa disimpan tanpa jadwal pupuk, atau klik tombol di bawah untuk menambahkan pupuk pertama.
                        </p>
                    </div>

                    <template x-for="(row, index) in fertilizers" :key="row.key">
                        <div class="rounded-xl border border-[#E2E8E4] bg-[#FBFCFB] p-4">
                            <template x-if="row.id">
                                <input type="hidden" :name="'fertilizers[' + index + '][id]'" :value="row.id">
                            </template>

                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-bold text-text-primary">
                                    Pupuk <span x-text="index + 1"></span>
                                </p>
                                <button type="button"
                                        @click="removeFertilizer(index)"
                                        class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg border border-[#F3C6C2] bg-white px-2.5 text-xs font-semibold text-[#B42318] transition-colors hover:border-[#B42318]/40 hover:bg-[#FEF3F2] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B42318]/30">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M10 7V5h4v2m-6 0 .7 12h6.6L16 7" />
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>

                            <div class="mt-3.5 grid gap-3.5 sm:grid-cols-6">
                                <div class="sm:col-span-3">
                                    <label :for="'fertilizer-name-' + index" class="mb-1.5 block text-xs font-semibold text-text-primary">Nama Pupuk <span class="text-[#B42318]">*</span></label>
                                    <input :id="'fertilizer-name-' + index"
                                           :name="'fertilizers[' + index + '][fertilizer_name]'"
                                           type="text"
                                           x-model="row.fertilizer_name"
                                           required
                                           maxlength="255"
                                           placeholder="Contoh: Pupuk Kandang"
                                           class="h-10 w-full rounded-xl border border-[#E2E8E4] bg-white px-3 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                </div>

                                <div class="sm:col-span-3">
                                    <label :for="'fertilizer-type-' + index" class="mb-1.5 block text-xs font-semibold text-text-primary">Jenis Pupuk <span class="text-[#B42318]">*</span></label>
                                    <select :id="'fertilizer-type-' + index"
                                            :name="'fertilizers[' + index + '][type]'"
                                            x-model="row.type"
                                            required
                                            class="h-10 w-full appearance-none rounded-xl border border-[#E2E8E4] bg-white px-3 pr-8 text-sm font-medium text-text-primary transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                        @foreach ($fertilizerTypeLabels as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="sm:col-span-2">
                                    <label :for="'fertilizer-day-' + index" class="mb-1.5 block text-xs font-semibold text-text-primary">Hari Pemicu <span class="text-[#B42318]">*</span></label>
                                    <div class="relative">
                                        <input :id="'fertilizer-day-' + index"
                                               :name="'fertilizers[' + index + '][trigger_day]'"
                                               type="number"
                                               min="1"
                                               max="730"
                                               step="1"
                                               x-model.number="row.trigger_day"
                                               required
                                               placeholder="Contoh: 7"
                                               class="h-10 w-full rounded-xl border border-[#E2E8E4] bg-white pl-3 pr-12 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-medium text-text-secondary">hari</span>
                                    </div>
                                </div>

                                <div class="sm:col-span-4">
                                    <label :for="'fertilizer-dosage-' + index" class="mb-1.5 block text-xs font-semibold text-text-primary">Dosis <span class="text-[#B42318]">*</span></label>
                                    <input :id="'fertilizer-dosage-' + index"
                                           :name="'fertilizers[' + index + '][dosage]'"
                                           type="text"
                                           x-model="row.dosage"
                                           required
                                           maxlength="255"
                                           placeholder="Contoh: 10–15 ton/ha atau 300 gram/tanaman"
                                           class="h-10 w-full rounded-xl border border-[#E2E8E4] bg-white px-3 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                                </div>

                                <div class="sm:col-span-6">
                                    <label :for="'fertilizer-method-' + index" class="mb-1.5 block text-xs font-semibold text-text-primary">Cara Aplikasi <span class="text-[#B42318]">*</span></label>
                                    <textarea :id="'fertilizer-method-' + index"
                                              :name="'fertilizers[' + index + '][application_method]'"
                                              x-model="row.application_method"
                                              rows="2"
                                              required
                                              maxlength="2000"
                                              placeholder="Contoh: Taburkan merata pada bedengan lalu siram tipis"
                                              class="w-full rounded-xl border border-[#E2E8E4] bg-white px-3 py-2.5 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <button type="button"
                        @click="addFertilizer()"
                        class="mt-4 inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-dashed border-primary/40 bg-primary-soft px-4 text-sm font-semibold text-primary transition-colors hover:border-primary/60 hover:bg-[#DDEBE2] focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Tambah Jadwal Pupuk</span>
                </button>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ $backUrl }}"
                   class="inline-flex h-11 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-5 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12.5 9.5 17 19 7.5" />
                    </svg>
                    <span>{{ $isEdit ? 'Perbarui Fase Tumbuh' : 'Tambah Fase Tumbuh' }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection
