@extends('layouts.front')

@section('title', __($pageTitleKey))

@section('content')
    @include('front.partials.page-header', [
        'title' => __($pageTitleKey),
        'image' => $breadcrumbImage ?? 'images/breadcrumbs/about.jpg',
    ])

    <div class="rs-club sec-spacer">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="rs-club-text">
                        <p class="lead">{{ __('front.page_coming_soon') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
