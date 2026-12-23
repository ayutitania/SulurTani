@props(['plant'])

@php
    $plant->loadMissing('varieties');

    $categoryLabel = \App\Models\Plant::CATEGORY_LABELS[$plant->category]
        ?? ucfirst(str_replace('_', ' ', (string) $plant->category));

    $varietyCount = $plant->varieties_count ?? $plant->varieties->count();
    $minDays = $plant->varieties->min('days_to_harvest');
    $maxDays = $plant->varieties->max('days_to_harvest');

    if ($varietyCount === 0 || $minDays === null || $maxDays === null) {
        $daysLabel = 'Belum ada varietas';
    } elseif ($minDays === $maxDays) {
        $daysLabel = "{$minDays} hari";
    } else {
        $daysLabel = "{$minDays}–{$maxDays} hari";
    }

    $zoneLabel = \App\Models\Plant::ALTITUDE_LABELS[$plant->altitude_zone]
        ?? ucfirst((string) $plant->altitude_zone);
    $zoneClasses = $plant->altitude_zone === 'tinggi'
        ? 'bg-season-kemarau-bg text-season-kemarau-text'
        : 'bg-primary-soft text-primary';

    $imageUrl = $plant->image_path ? asset($plant->image_path) : asset('images/logo.png');
@endphp

<a href="{{ route('plants.show', $plant->slug) }}"
   {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8E4] bg-surface-card shadow-[0_1px_2px_rgba(16,24,20,0.04)] transition-shadow duration-200 hover:shadow-lg']) }}>
    <div class="relative aspect-[4/3] w-full overflow-hidden bg-primary-soft">
        @if ($plant->image_path)
            <img src="{{ $imageUrl }}"
                 alt="{{ $plant->name }}"
                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                 loading="lazy">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary-soft via-[#F1F7F2] to-accent-soft">
                <img src="{{ $imageUrl }}"
                     alt="Logo Sulur Tani"
                     class="h-20 w-auto opacity-85"
                     loading="lazy">
            </div>
        @endif

        <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-primary shadow-sm backdrop-blur">
            {{ $categoryLabel }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-3">
            <h3 class="text-lg font-bold leading-snug tracking-tight text-text-primary">{{ $plant->name }}</h3>
            <span class="inline-flex shrink-0 items-center whitespace-nowrap rounded-full bg-primary-soft px-2.5 py-1 text-[11px] font-semibold text-primary">
                {{ $varietyCount }} varietas
            </span>
        </div>

        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-text-secondary">{{ $plant->summary }}</p>

        <div class="mt-auto flex flex-wrap items-center gap-2 pt-5">
            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-phase-panen-text">
                {{ $daysLabel }}
            </span>

            <x-season-badge :season="$plant->ideal_season" />

            <span class="inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $zoneClasses }}">
                {{ $zoneLabel }}
            </span>
        </div>
    </div>
</a>
