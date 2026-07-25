@extends('layouts.front')

@section('title', __('nav.register'))

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <h1 class="h3 mb-4">{{ __('nav.register') }}</h1>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register.post', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nom</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Mot de passe</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password_confirmation">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('nav.register') }}</button>
                    </form>
                    <p class="mt-3 mb-0">
                        <a href="{{ route('login', ['locale' => app()->getLocale()]) }}">{{ __('nav.login') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
