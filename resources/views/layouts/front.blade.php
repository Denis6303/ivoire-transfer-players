<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('front.partials.head')
    @stack('styles')
</head>
<body class="home-two">
    @include('front.partials.loader')
    @include('front.partials.header')

    @if (session('success'))
        <div class="container pt-3">
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="{{ __('app.close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
    @endif

    @yield('content')

    @include('front.partials.footer')
    @include('front.partials.back-to-top')
    @include('front.partials.search-modal')
    @include('front.partials.scripts')
    @stack('scripts')
</body>
</html>
