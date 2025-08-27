@extends('layouts.main')
@section('metaTitle', 'Home | Nepali BNB')
@section('metaDescription', 'Explore vacation rentals, homestays, and guest houses in Nepal. Book your perfect stay now!')
@section('metaKeywords', 'vacation rentals, homestays Nepal, affordable lodging Kathmandu, Nepali BNB, travel Nepal, guest houses Pokhara, booking vacation home')
@section('metaImage', asset('default/logo.png'))
@section('metaRobots', 'index, follow')

@section('content')
    @include('partials.front.search_section')
    @include('partials.front.category_section')
    @include('partials.front.ktm_section')
    @include('partials.front.newsletter_secttion')
@endsection
