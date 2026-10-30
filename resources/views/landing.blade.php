@extends('layouts.landing')

@section('content')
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
