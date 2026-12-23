@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit' : 'Tambah').' Tanaman Induk - Admin Sulur Tani')
@section('breadcrumb', ($isEdit ? 'Edit' : 'Tambah').' Tanaman Induk')

@section('content')
    @php
        $currentImage = $plant->image_path ? asset($plant->image_path) : asset('images/logo.png');
        $isFallback = ! $plant->image_path;
        $inputClass = fn (string $field): string => 'h-11 w-full rounded-xl border bg-white px-3.5 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 '
            .($errors->has($field)
                ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15'
                : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20');
        $selectClass = fn (string $field): string => $inputClass($field).' appearance-none pr-10';
    @endphp

    <div class="mx-auto max-w-4xl">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <a href="{{ route('admin.plants.index') }}"
                   class="mb-3 inline-flex items-center gap-1.5 text-xs font-semibold text-text-secondary transition-colors hover:text-primary">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" />
                    </svg>
                    <span>Kembali ke Tanaman Induk</span>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">
                    {{ $isEdit ? 'Edit Tanaman Induk' : 'Tambah Tanaman Induk' }}
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                    {{ $isEdit
                        ? 'Perbarui informasi komoditas, musim ideal, dan gambar yang tampil di katalog pengguna.'
                        : 'Lengkapi informasi dasar komoditas baru. Slug akan dibuat otomatis dan unik dari nama tanaman.' }}
                </p>
            </div>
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
              action="{{ $isEdit ? route('admin.plants.update', $plant) : route('admin.plants.store') }}"
              enctype="multipart/form-data"
              class="mt-5 space-y-5"
              novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            {{-- Informasi utama --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-text-primary">Informasi Utama</h2>
                    @if ($isEdit)
                        <span class="rounded-full bg-[#F1F4F2] px-3 py-1 text-[11px] font-medium text-text-secondary">
                            Slug: <span class="font-semibold text-text-primary">{{ $plant->slug }}</span>
                        </span>
                    @endif
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Nama Tanaman Induk <span class="text-[#B42318]">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name', $plant->name) }}" required maxlength="255"
                               placeholder="Contoh: Cabai"
                               class="{{ $inputClass('name') }}"
                               aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Kategori <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <select id="category" name="category" required class="{{ $selectClass('category') }}">
                                @foreach ($categories as $value => $label)
                                    <option value="{{ $value }}" @selected(old('category', $plant->category) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                        @error('category')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="altitude_zone" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Zona Lahan Bali <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <select id="altitude_zone" name="altitude_zone" required class="{{ $selectClass('altitude_zone') }}">
                                @foreach ($altitudes as $value => $label)
                                    <option value="{{ $value }}" @selected(old('altitude_zone', $plant->altitude_zone) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                        @error('altitude_zone')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ideal_season" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Musim Ideal Tanam <span class="text-[#B42318]">*</span></label>
                        <div class="relative">
                            <select id="ideal_season" name="ideal_season" required class="{{ $selectClass('ideal_season') }}">
                                @foreach ($seasons as $value => $label)
                                    <option value="{{ $value }}" @selected(old('ideal_season', $plant->ideal_season) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                        @error('ideal_season')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="soil_ph" class="mb-1.5 block text-[13px] font-semibold text-text-primary">pH Tanah Ideal <span class="text-[#B42318]">*</span></label>
                        <input id="soil_ph" name="soil_ph" type="text" value="{{ old('soil_ph', $plant->soil_ph) }}" required maxlength="20"
                               placeholder="Contoh: 5,5-6,8"
                               class="{{ $inputClass('soil_ph') }}"
                               aria-invalid="{{ $errors->has('soil_ph') ? 'true' : 'false' }}">
                        @error('soil_ph')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="spacing_cm" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Jarak Tanam <span class="text-[#B42318]">*</span></label>
                        <input id="spacing_cm" name="spacing_cm" type="text" value="{{ old('spacing_cm', $plant->spacing_cm) }}" required maxlength="50"
                               placeholder="Contoh: 50 x 60 cm"
                               class="{{ $inputClass('spacing_cm') }}"
                               aria-invalid="{{ $errors->has('spacing_cm') ? 'true' : 'false' }}">
                        @error('spacing_cm')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="sunlight" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Kebutuhan Sinar Matahari <span class="text-[#B42318]">*</span></label>
                        <input id="sunlight" name="sunlight" type="text" value="{{ old('sunlight', $plant->sunlight) }}" required maxlength="255"
                               placeholder="Contoh: Sinar matahari penuh"
                               class="{{ $inputClass('sunlight') }}"
                               aria-invalid="{{ $errors->has('sunlight') ? 'true' : 'false' }}">
                        @error('sunlight')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Deskripsi & tips --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <h2 class="text-base font-bold text-text-primary">Deskripsi &amp; Tips Bali</h2>
                <div class="mt-4 grid gap-4">
                    <div>
                        <label for="summary" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Ringkasan Singkat <span class="text-[#B42318]">*</span></label>
                        <textarea id="summary" name="summary" rows="3" required maxlength="2000"
                                  placeholder="Jelaskan gambaran singkat komoditas ini untuk katalog pengguna..."
                                  class="w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 {{ $errors->has('summary') ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' }}"
                                  aria-invalid="{{ $errors->has('summary') ? 'true' : 'false' }}">{{ old('summary', $plant->summary) }}</textarea>
                        @error('summary')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bali_tips" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Tips Budidaya Bali <span class="text-[#B42318]">*</span></label>
                        <textarea id="bali_tips" name="bali_tips" rows="3" required maxlength="2000"
                                  placeholder="Tuliskan catatan khusus kondisi iklim dan lahan Bali..."
                                  class="w-full rounded-xl border bg-white px-3.5 py-3 text-sm leading-relaxed text-text-primary transition-colors placeholder:text-text-secondary/60 focus:outline-none focus:ring-2 {{ $errors->has('bali_tips') ? 'border-[#DC2626] focus:border-[#DC2626] focus:ring-[#DC2626]/15' : 'border-[#E2E8E4] focus:border-primary focus:ring-primary/20' }}"
                                  aria-invalid="{{ $errors->has('bali_tips') ? 'true' : 'false' }}">{{ old('bali_tips', $plant->bali_tips) }}</textarea>
                        @error('bali_tips')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Gambar tanaman --}}
            <section class="rounded-2xl border border-[#E2E8E4] bg-white p-5 shadow-[0_1px_2px_rgba(16,24,20,0.03)] sm:p-6">
                <h2 class="text-base font-bold text-text-primary">Gambar Tanaman</h2>
                <p class="mt-1 text-sm text-text-secondary">
                    Gambar ditampilkan di katalog dan panel admin. Jika belum ada gambar, logo Sulur Tani akan dipakai sebagai fallback.
                </p>

                <div class="mt-4 flex flex-col gap-5 sm:flex-row sm:items-start"
                     x-data="{
                         preview: null,
                         fileName: '',
                         pick(event) {
                             const file = event.target.files && event.target.files[0];
                             if (! file) { this.preview = null; this.fileName = ''; return; }
                             this.fileName = file.name;
                             this.preview = URL.createObjectURL(file);
                         }
                     }">
                    <span class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[#E2E8E4] bg-primary-soft">
                        <img src="{{ $currentImage }}"
                             alt="Pratinjau gambar {{ $plant->name ?: 'tanaman' }}"
                             class="h-full w-full {{ $isFallback ? 'object-contain p-2' : 'object-cover' }}"
                             x-show="! preview">
                        <img x-show="preview" x-cloak :src="preview" alt="Pratinjau gambar baru" class="h-full w-full object-cover">
                    </span>
                    <div class="min-w-0 flex-1">
                        <label for="image" class="mb-1.5 block text-[13px] font-semibold text-text-primary">Unggah Gambar Baru (opsional)</label>
                        <input id="image"
                               name="image"
                               type="file"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               @change="pick($event)"
                               class="block w-full cursor-pointer rounded-xl border border-[#E2E8E4] bg-white text-sm text-text-secondary file:mr-3 file:cursor-pointer file:rounded-l-xl file:border-0 file:bg-primary-soft file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-primary hover:file:bg-[#DDEBE2] focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <p class="mt-1.5 text-xs leading-relaxed text-text-secondary">
                            Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Gambar disimpan di <code class="rounded bg-[#F1F4F2] px-1 py-0.5 text-[11px]">public/images/plants/</code>.
                        </p>
                        <p x-show="fileName" x-cloak class="mt-1.5 text-xs font-medium text-primary" x-text="'Berkas dipilih: ' + fileName"></p>
                        @error('image')
                            <p class="mt-1.5 text-xs font-medium text-[#B42318]" role="alert">{{ $message }}</p>
                        @enderror

                        @if ($isEdit && $plant->image_path)
                            <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-sm text-text-secondary">
                                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))
                                       class="h-4 w-4 rounded border-[#C7D2CB] accent-[#1F5E3B]">
                                <span>Hapus gambar saat ini (gunakan logo fallback)</span>
                            </label>
                        @endif
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.plants.index') }}"
                   class="inline-flex h-11 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-5 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12.5 9.5 17 19 7.5" />
                    </svg>
                    <span>{{ $isEdit ? 'Perbarui Tanaman Induk' : 'Simpan Tanaman Induk' }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection
