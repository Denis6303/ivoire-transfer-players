@extends('layouts.front')

@section('title', __('front.contact_title'))
@section('meta_description', __('front.contact_lead'))

@section('content')
    @include('front.partials.page-header', [
        'title' => __('front.contact_title'),
        'image' => 'images/breadcrumbs/contact.jpg',
    ])

    <div class="contact-page-section sec-spacer">
        <div class="container">
            <div class="map-text">
                <h3>{{ __('front.location') }}</h3>
                <p>{{ __('front.contact_lead') }}</p>
            </div>
            <div class="row contact-address-section">
                <div class="col-md-4 contact-pd">
                    <div class="contact-address">
                        <i class="fa fa-map-marker"></i>
                        <h4>{{ __('front.address') }}</h4>
                        <p>Abidjan, Côte d'Ivoire</p>
                    </div>
                </div>
                <div class="col-md-4 contact-pd">
                    <div class="contact-phone">
                        <i class="fa fa-phone"></i>
                        <h4>{{ __('front.phone') }}</h4>
                        <a href="tel:+2250000000000">+225 00 00 00 00 00</a>
                    </div>
                </div>
                <div class="col-md-4 contact-pd">
                    <div class="contact-email">
                        <i class="fa fa-envelope"></i>
                        <h4>{{ __('front.email') }}</h4>
                        <a href="mailto:{{ config('mail.from.address', 'contact@ivoiretransferplayers.com') }}">
                            <p>{{ config('mail.from.address', 'contact@ivoiretransferplayers.com') }}</p>
                        </a>
                    </div>
                </div>
            </div>

            <div class="contact-comment-section">
                <h3>{{ __('front.contact_form') }}</h3>
                <form action="#" method="post" onsubmit="return false;">
                    @csrf
                    <fieldset>
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>{{ __('front.first_name') }}*</label>
                                    <input name="fname" class="form-control" type="text">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>{{ __('front.last_name') }}*</label>
                                    <input name="lname" class="form-control" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>{{ __('front.email') }}*</label>
                                    <input name="email" class="form-control" type="email">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>{{ __('front.phone') }}</label>
                                    <input name="phone" class="form-control" type="text">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('front.message') }}*</label>
                            <textarea cols="40" rows="10" name="message" class="textarea form-control"></textarea>
                        </div>
                        <div class="form-group mb-0">
                            <input class="btn-send" type="submit" value="{{ __('front.send') }}">
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
@endsection
