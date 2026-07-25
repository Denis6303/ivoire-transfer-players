@props([
    'title',
    'breadcrumb' => null,
    'image' => 'images/breadcrumbs/about.jpg',
])

@php
    $locale = app()->getLocale();
@endphp
<div class="rs-breadcrumbs sec-color">
    <img src="{{ asset($image) }}" alt="{{ $title }}">
    <div class="breadcrumbs-inner">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="page-title">{{ $title }}</h1>
                    <ul>
                        <li>
                            <a class="active" href="{{ route('home', ['locale' => $locale]) }}">{{ __('nav.home') }}</a>
                        </li>
                        <li>{{ $breadcrumb ?? $title }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
