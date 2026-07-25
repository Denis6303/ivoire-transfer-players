@extends('layouts.front')

@section('title', __('front.home_title'))
@section('meta_description', __('front.home_lead'))

@section('content')
    @include('front.home._template_body')
@endsection
