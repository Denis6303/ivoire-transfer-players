@php
    $locale = app()->getLocale();
    $isHome = request()->routeIs('home');
    $headerClass = $isHome ? '' : 'header-inner-page';
    $contactEmail = config('mail.from.address', 'contact@ivoiretransferplayers.com');
    $mainNavigation = config('ivoiretransferplayers.main_navigation', []);
@endphp
<header class="{{ $headerClass }}">
    <div class="header-top-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="header-top-left">
                        <ul>
                            <li>
                                <a href="mailto:{{ $contactEmail }}">
                                    <i class="fa fa-envelope-o" aria-hidden="true"></i> {{ $contactEmail }}
                                </a>
                            </li>
                            <li>
                                <img src="{{ asset('images/logo/flag'.($locale === 'en' ? '2' : '').'.jpg') }}" alt="">
                                <a href="#">{{ app()->getLocale() === 'en' ? __('lang.en') : __('lang.fr') }}
                                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                                </a>
                                <ul>
                                    @foreach (config('ivoiretransferplayers.supported_locales', ['fr', 'en']) as $lang)
                                        @continue($lang === $locale)
                                        <li>
                                            <img src="{{ asset('images/logo/flag'.($lang === 'en' ? '2' : '').'.jpg') }}" alt="">
                                            <a href="{{ switch_locale_url($lang) }}">{{ $lang === 'en' ? __('lang.en') : __('lang.fr') }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div class="social-media-area">
                        <nav>
                            <ul>
                                @include('front.partials.social-links', ['variant' => 'header'])
                                @guest
                                    <li class="log">
                                        <a href="{{ route('login', ['locale' => $locale]) }}">
                                            <i class="fa fa-sign-in" aria-hidden="true"></i> {{ __('nav.login') }}
                                        </a>
                                    </li>
                                    <li class="sign">
                                        <a href="{{ route('register', ['locale' => $locale]) }}"><span>/</span> {{ __('nav.register') }}</a>
                                    </li>
                                @else
                                    <li class="log">
                                        <form action="{{ route('logout', ['locale' => $locale]) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link p-0 text-white border-0" style="font-size:inherit;background:none;">
                                                <i class="fa fa-sign-out" aria-hidden="true"></i> {{ __('nav.logout') }}
                                            </button>
                                        </form>
                                    </li>
                                @endguest
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-middle-area menu-sticky">
        <div class="container">
            <div class="row ivtp-header-middle">
                {{-- Logo retiré provisoirement --}}
                <div class="col-md-12 col-sm-12 col-xs-12 mobile-menu">
                    <div class="main-menu">
                        <a class="rs-menu-toggle"><i class="fa fa-bars"></i>{{ __('nav.menu') }}</a>
                        <nav class="rs-menu">
                            <ul class="nav-menu">
                                <li class="{{ $isHome ? 'current-menu-item current_page_item' : '' }}">
                                    <a href="{{ route('home', ['locale' => $locale]) }}">{{ __('nav.home') }}</a>
                                </li>

                                @foreach ($mainNavigation as $navItem)
                                    @php
                                        $isActive = request()->routeIs($navItem['active']);
                                    @endphp
                                    <li class="menu-item-has-children {{ $isActive ? 'current-menu-item current_page_item' : '' }}">
                                        <a href="#">{{ __($navItem['label']) }}</a>
                                        <ul class="sub-menu">
                                            @foreach ($navItem['children'] as $child)
                                                <li>
                                                    <a href="{{ route($child['route'], ['locale' => $locale]) }}">
                                                        {{ __($child['label']) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach

                                <li class="{{ request()->routeIs('contact') ? 'current-menu-item current_page_item' : '' }}">
                                    <a href="{{ route('contact', ['locale' => $locale]) }}">{{ __('nav.contact') }}</a>
                                </li>
                                {{-- Recherche retirée provisoirement --}}
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
