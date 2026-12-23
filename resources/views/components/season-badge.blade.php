@props(['season' => 'sepanjang_tahun', 'label' => null])

@php
    $seasonValue = $season instanceof \BackedEnum ? $season->value : (string) $season;

    $seasonConfig = [
        'kemarau' => [
            'label' => 'Musim Kemarau',
            'classes' => 'bg-season-kemarau-bg text-season-kemarau-text',
        ],
        'hujan' => [
            'label' => 'Musim Hujan',
            'classes' => 'bg-season-hujan-bg text-season-hujan-text',
        ],
        'sepanjang_tahun' => [
            'label' => 'Sepanjang Tahun',
            'classes' => 'bg-primary-soft text-phase-vegetatif-text',
        ],
    ];

    $config = $seasonConfig[$seasonValue] ?? $seasonConfig['sepanjang_tahun'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {$config['classes']}"]) }}>
    {{ $label ?? $config['label'] }}
</span>
