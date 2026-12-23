@extends('layouts.admin')

@section('title', 'Tanaman Induk - Admin Sulur Tani')
@section('breadcrumb', 'Tanaman Induk')

@section('content')
    @php
        $categoryPills = ['' => 'Semua'] + $categoryGroups;
        $hasActiveFilter = $filters['q'] !== '' || $filters['kategori'] !== '';
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-bold tracking-tight text-text-primary sm:text-[28px]">Master Tanaman Induk</h1>
            <p class="mt-2 text-sm leading-relaxed text-text-secondary">
                Kelola daftar komoditas utama yang ditampilkan di Katalog Tanaman pengguna.
            </p>
        </div>
        <a href="{{ route('admin.plants.create') }}"
           class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Tambah Tanaman Induk</span>
        </a>
    </div>

    {{-- Pencarian & filter kategori --}}
    <div class="mt-6 rounded-2xl border border-[#E2E8E4] bg-white p-4 shadow-[0_1px_2px_rgba(16,24,20,0.03)]">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('admin.plants.index') }}" class="relative w-full lg:max-w-[460px]" role="search">
                @if ($filters['kategori'] !== '')
                    <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                @endif
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-secondary/70">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                        <circle cx="11" cy="11" r="6.5" />
                        <path stroke-linecap="round" d="m16 16 4 4" />
                    </svg>
                </span>
                <label for="plant-search" class="sr-only">Cari nama tanaman induk</label>
                <input id="plant-search"
                       type="search"
                       name="q"
                       value="{{ $filters['q'] }}"
                       placeholder="Cari nama tanaman induk..."
                       class="h-11 w-full rounded-xl border border-[#E2E8E4] bg-white pl-10 pr-4 text-sm text-text-primary transition-colors placeholder:text-text-secondary/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                <button type="submit" class="sr-only">Cari</button>
            </form>

            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori tanaman">
                @foreach ($categoryPills as $key => $label)
                    <a href="{{ route('admin.plants.index', array_filter(['q' => $filters['q'], 'kategori' => $key], fn ($value) => $value !== '')) }}"
                       @class([
                           'inline-flex h-9 items-center justify-center rounded-full border px-4 text-[13px] font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40',
                           'border-primary bg-primary text-white' => $filters['kategori'] === $key,
                           'border-[#E2E8E4] bg-white text-text-primary hover:border-primary/40 hover:bg-primary-soft' => $filters['kategori'] !== $key,
                       ])
                       @if ($filters['kategori'] === $key) aria-current="true" @endif>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Tabel tanaman induk --}}
    <section class="mt-5 overflow-hidden rounded-2xl border border-[#E2E8E4] bg-white shadow-[0_1px_2px_rgba(16,24,20,0.03)]" aria-label="Daftar tanaman induk">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead>
                    <tr class="border-b border-[#EEF2EF] bg-[#FBFCFB] text-[13px] font-medium text-text-secondary">
                        <th scope="col" class="w-[92px] px-6 py-4 font-medium">Thumbnail</th>
                        <th scope="col" class="px-4 py-4 font-medium">Nama Tanaman Induk</th>
                        <th scope="col" class="w-[130px] px-4 py-4 font-medium">Kategori</th>
                        <th scope="col" class="w-[150px] px-4 py-4 font-medium">Varietas Terkait</th>
                        <th scope="col" class="w-[170px] px-6 py-4 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF2EF]">
                    @forelse ($plants as $plant)
                        @php
                            $thumbUrl = $plant->image_path ? asset($plant->image_path) : asset('images/logo.png');
                            $isFallback = ! $plant->image_path;
                        @endphp
                        <tr class="align-middle transition-colors hover:bg-[#FAFCFA]">
                            <td class="px-6 py-4">
                                <span class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-xl border border-[#E2E8E4] bg-primary-soft">
                                    <img src="{{ $thumbUrl }}"
                                         alt="Gambar {{ $plant->name }}"
                                         class="h-full w-full {{ $isFallback ? 'object-contain p-1.5' : 'object-cover' }}"
                                         loading="lazy">
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-[15px] font-bold text-text-primary">{{ $plant->name }}</p>
                                <p class="mt-1 line-clamp-1 max-w-[420px] text-sm text-text-secondary">{{ $plant->summary }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span @class([
                                    'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-accent-soft text-phase-panen-text' => $plant->categoryGroup() === 'buah',
                                    'bg-primary-soft text-primary' => $plant->categoryGroup() !== 'buah',
                                ])>
                                    {{ $plant->categoryGroupLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#F1F4F2] px-3 py-1 text-xs font-semibold text-text-primary">
                                    {{ $plant->varieties_count }} Varietas
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.plants.edit', $plant) }}"
                                       class="inline-flex h-9 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-3.5 text-xs font-semibold text-text-primary transition-colors hover:border-primary/40 hover:bg-primary-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.plants.destroy', $plant) }}"
                                          onsubmit="return confirm('Hapus tanaman induk ini? Semua varietas, fase tumbuh, dan jadwal pupuk terkait juga akan dihapus.')">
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
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-soft text-primary">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c0-8.5 5.5-14.5 15.5-15.5C21 14 15 20 6.5 20H5Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 20c1.5-4.5 4.5-8 9-10.5" />
                                    </svg>
                                </div>
                                <p class="mt-4 text-sm font-bold text-text-primary">
                                    {{ $hasActiveFilter ? 'Tanaman induk tidak ditemukan' : 'Belum ada tanaman induk' }}
                                </p>
                                <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-text-secondary">
                                    {{ $hasActiveFilter
                                        ? 'Coba kata kunci lain atau ubah filter kategori untuk melihat daftar lainnya.'
                                        : 'Tambahkan komoditas utama pertama agar dapat dikelola varietas dan fase tumbuhnya.' }}
                                </p>
                                <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                                    @if ($hasActiveFilter)
                                        <a href="{{ route('admin.plants.index') }}"
                                           class="inline-flex h-10 items-center justify-center rounded-xl border border-[#E2E8E4] bg-white px-4 text-sm font-semibold text-text-primary transition-colors hover:bg-primary-soft">
                                            Reset Filter
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.plants.create') }}"
                                       class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-hover">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                        </svg>
                                        <span>Tambah Tanaman Induk</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($plants->isNotEmpty())
        <p class="mt-3 px-1 text-xs text-text-secondary">
            Menampilkan {{ $plants->count() }} dari {{ $totalPlants }} tanaman induk.
        </p>
    @endif
@endsection
