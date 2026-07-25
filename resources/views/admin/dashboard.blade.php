@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <p class="mb-0">Bienvenue sur le back-office {{ config('app.name') }}.</p>
        </div>
    </div>
@endsection
