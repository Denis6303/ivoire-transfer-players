@extends('layouts.front')

@section('title', __('nav.login'))

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <h1 class="h3 mb-4">{{ __('nav.login') }}</h1>
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.post', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Mot de passe</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('nav.login') }}</button>
                    </form>
                    <p class="mt-3 mb-0">
                        <a href="{{ route('register', ['locale' => app()->getLocale()]) }}">{{ __('nav.register') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
