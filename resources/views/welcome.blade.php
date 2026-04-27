@extends('landing.layout')

@section('content')
    @include('landing.partials.hero')
    @include('landing.partials.features')
    @include('landing.partials.how-it-works')
    @include('landing.partials.api')
    @include('landing.partials.pricing')
    @include('landing.partials.testimonials')
    @include('landing.partials.faq')
@endsection
