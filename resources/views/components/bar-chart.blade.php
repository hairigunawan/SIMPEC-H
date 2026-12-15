@props([
    'rows' => [],
    'label' => 'Grafik karung per minggu',
])

<div {{ $attributes->class(['relative h-56 sm:h-64']) }}>
    <canvas
        data-supervisor-chart
        data-chart="{{ \Illuminate\Support\Js::encode($rows) }}"
        role="img"
        aria-label="{{ $label }}"
    ></canvas>
</div>
