@php
    $locale = app()->getLocale();
    $altLocale = $locale === 'fr' ? 'en' : 'fr';
    $siteName = config('app.name');
    $metaTitle = trim(strip_tags($__env->yieldContent('title')));
    $fullTitle = $metaTitle ? "$metaTitle - $siteName" : $siteName;
    $metaDesc = trim(strip_tags($__env->yieldContent('meta_description'))) ?: __('front.default_meta_description');
    $metaImageRaw = trim($__env->yieldContent('meta_image')) ?: site_og_image();
    $metaImage = preg_match('/^https?:\/\//i', $metaImageRaw) ? $metaImageRaw : url($metaImageRaw);
    $canonicalUrl = trim($__env->yieldContent('canonical')) ?: url()->current();
@endphp
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="{{ Str::limit($metaDesc, 160) }}">

<title>{{ $fullTitle }}</title>

<link rel="canonical" href="{{ $canonicalUrl }}">
<link rel="alternate" hreflang="fr" href="{{ str_replace("/$altLocale/", '/fr/', $canonicalUrl) }}">
<link rel="alternate" hreflang="en" href="{{ str_replace("/$locale/", '/en/', $canonicalUrl) }}">
<link rel="alternate" hreflang="x-default" href="{{ str_replace("/$locale/", '/fr/', $canonicalUrl) }}">

<meta property="og:type" content="{{ $__env->yieldContent('og_type') ?: 'website' }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ Str::limit($metaDesc, 200) }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $metaImage }}">

<link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/fav.png') }}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('css/rsmenu-main.css') }}">
<link rel="stylesheet" href="{{ asset('css/rsmenu-transitions.css') }}">
<link rel="stylesheet" href="{{ asset('css/hover-min.css') }}">
<link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('css/owl.carousel.css') }}">
<link rel="stylesheet" href="{{ asset('css/time-circles.css') }}">
<link rel="stylesheet" href="{{ asset('css/slick.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/ivtp-header.css') }}">

<script src="{{ asset('js/modernizr-2.8.3.min.js') }}"></script>
