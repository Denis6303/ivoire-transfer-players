<?php

if (! function_exists('formatNumber')) {
    function formatNumber(int|float $number): string
    {
        return number_format((float) $number, 0, ',', ' ');
    }
}

if (! function_exists('switch_locale_url')) {
    /**
     * URL courante avec un autre segment de langue (ex. /fr/joueurs → /en/joueurs).
     */
    function switch_locale_url(string $locale): string
    {
        $supported = config('ivoiretransferplayers.supported_locales', ['fr', 'en']);
        if (! in_array($locale, $supported, true)) {
            return url('/'.config('app.locale'));
        }

        $path = trim(request()->path(), '/');
        $segments = $path === '' ? [] : explode('/', $path);

        if (count($segments) > 0 && in_array($segments[0], $supported, true)) {
            $segments[0] = $locale;

            return url(implode('/', $segments));
        }

        return url($locale);
    }
}

if (! function_exists('site_og_image')) {
    function site_og_image(): string
    {
        return asset('images/logo.png');
    }
}
