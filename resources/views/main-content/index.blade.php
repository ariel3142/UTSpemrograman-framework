@extends('main-content.layout.main')

@section('title', 'Home - Restoran')

@section('content')
    @include('main-content.partials.hero')
    @include('main-content.partials.service')
    @include('main-content.partials.about')
    @include('main-content.partials.menu')
    @include('main-content.partials.booking')
    @include('main-content.partials.team')
    @include('main-content.partials.testimonial')
@endsection
