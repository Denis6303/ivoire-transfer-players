@props(['variant' => 'header'])

@php
    $social = config('ivoiretransferplayers.social', []);
@endphp

@if ($variant === 'header')
    <li><a href="{{ data_get($social, 'facebook.url', '#') }}" class="active" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook"></i></a></li>
    <li><a href="{{ data_get($social, 'twitter.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-twitter"></i></a></li>
    <li><a href="{{ data_get($social, 'instagram.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-instagram"></i></a></li>
    <li><a href="{{ data_get($social, 'youtube.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-youtube-play"></i></a></li>
@elseif ($variant === 'footer')
    <li><a href="{{ data_get($social, 'facebook.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook"></i></a></li>
    <li><a href="{{ data_get($social, 'twitter.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-twitter"></i></a></li>
    <li><a href="{{ data_get($social, 'instagram.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-instagram"></i></a></li>
    <li><a href="{{ data_get($social, 'youtube.url', '#') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-youtube-play"></i></a></li>
@endif
