@extends('layouts.front')

@section('title', __('front.about_title'))
@section('meta_description', __('front.about_lead'))

@section('content')
    @include('front.partials.page-header', [
        'title' => __('front.about_title'),
        'image' => 'images/breadcrumbs/about.jpg',
    ])

    <div class="rs-club sec-spacer">
        <div class="container">
            <h3 class="title-bg">{{ __('front.about_club') }}</h3>
            <div class="row">
                <div class="col-md-6 col-ms-12">
                    <div class="rs-club-text">
                        <p>{{ __('front.about_lead') }}</p>
                        <p>{{ __('front.about_text') }}</p>
                    </div>
                </div>
                <div class="col-md-6 col-ms-12">
                    <div class="rs-club-image">
                        <img src="{{ asset('images/breadcrumbs/club.jpg') }}" alt="{{ __('front.about_title') }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rs-history-area">
        <div class="container">
            <div class="row rs-vertical-bottom">
                <div class="col-md-3 col-sm-12">
                    <div class="rs-mission-image">
                        <img src="{{ asset('images/breadcrumbs/mission.png') }}" alt="">
                    </div>
                </div>
                <div class="col-md-9 col-sm-12">
                    <div class="history-innner">
                        <ul class="tabs-menu">
                            <li class="active">
                                <a data-toggle="tab" href="#history">
                                    <i class="fa fa-history"></i>
                                    <span>{{ __('front.history') }}</span>
                                </a>
                            </li>
                            <li>
                                <a data-toggle="tab" href="#mission">
                                    <i class="fa fa-futbol-o"></i>
                                    <span>{{ __('front.mission') }}</span>
                                </a>
                            </li>
                            <li>
                                <a data-toggle="tab" href="#vision">
                                    <i class="fa fa-eye-slash"></i>
                                    <span>{{ __('front.vision') }}</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div id="history" class="tab-pane fade in active">
                                <p>{{ __('front.history_text') }}</p>
                            </div>
                            <div id="mission" class="tab-pane fade">
                                <p>{{ __('front.mission_text') }}</p>
                            </div>
                            <div id="vision" class="tab-pane fade">
                                <p>{{ __('front.vision_text') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
