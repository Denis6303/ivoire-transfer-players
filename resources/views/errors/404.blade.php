@extends('layouts.front')

@section('title', __('errors.not_found_title'))

@section('content')
    @include('front.partials.page-header', [
        'title' => __('errors.not_found_title'),
        'image' => 'images/breadcrumbs/error-back.jpg',
    ])

    <div class="rs-error sec-spacer">
        <div class="container">
            <div class="error-image">
                <img src="{{ asset('images/breadcrumbs/error.jpg') }}" alt="404">
            </div>
            <div class="text-center mt-4">
                <p class="lead">{{ __('errors.not_found_lead') }}</p>
                <a href="{{ route('home', ['locale' => app()->getLocale()]) }}" class="btn btn-primary mt-3">{{ __('nav.home') }}</a>
            </div>
        </div>
    </div>
@endsection
