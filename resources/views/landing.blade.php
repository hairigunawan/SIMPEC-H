@extends('layouts.landing')

@section('content')
    @php
        // Tarif acuan yang sebelumnya disajikan di FAQ. Tidak dipakai untuk penagihan.
        $tarifAcuan = 35000;
        $bagianAcuan = ['Pengawas' => 2000, 'Operator' => 5000, 'Pembantu Operator' => 4000, 'Kas Desa' => 24000];
    @endphp
    @include('landing.hero')
    @include('landing.about')
    @include('landing.stats')
    @include('landing.services')
    @include('landing.showcase')
    @include('landing.problems')
    @include('landing.faq')
    @include('landing.cta')
    @include('landing.footer')
@endsection
