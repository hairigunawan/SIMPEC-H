{{--
    Foto dengan fallback gradien: kalau file gambar belum ada di public/images,
    blok tetap tampil (gradien) sehingga layout tidak kosong/rusak.

    <x-photo src="images/cta.jpg" tone="gold" alt="Deskripsi" class="h-64 rounded-3xl" />
--}}
@props(['src', 'tone' => 'green', 'alt' => ''])

@php
    $tones = [
        'green' => '#d6e3b8,#7a9a47',
        'gold'  => '#f1e0a4,#c99a3f',
        'sky'   => '#d4e6ee,#6aa0b8',
        'earth' => '#e3cfae,#8a6a3a',
    ];
    $gradient = $tones[$tone] ?? $tones['green'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-cover bg-center']) }}
     style="background-image:url('{{ asset($src) }}'),linear-gradient(135deg,{{ $gradient }})"
     role="img" aria-label="{{ $alt }}"></div>
