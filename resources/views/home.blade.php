@extends('layouts.app')

@section('title', 'Home')

@section('content')

@include('components.hero')

@include('components.features')

@include('components.featured-products')

@include('components.hotspot-section')

@include('components.trendy-collection')

@include('components.timer')

@include('components.testimonials') {{-- FIXED --}}

@include('components.best-sellers')

@include('components.recent-blog')

@include('components.promo-section')

@include('components.footer')

@endsection