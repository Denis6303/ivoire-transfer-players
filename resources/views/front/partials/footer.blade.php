@php $locale = app()->getLocale(); @endphp
<footer id="footer-section" class="footer-section">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h4 class="footer-title">{{ __('front.about_us') }}</h4>
                    <div class="about-widget">
                        <p>{{ __('front.footer_about') }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <h4 class="footer-title">{{ __('front.useful_links') }}</h4>
                    <ul class="sitemap-widget">
                        <li class="active"><a href="{{ route('home', ['locale' => $locale]) }}">{{ __('nav.home') }}</a></li>
                        <li><a href="{{ route('about', ['locale' => $locale]) }}">{{ __('nav.about') }}</a></li>
                        <li><a href="{{ route('contact', ['locale' => $locale]) }}">{{ __('nav.contact') }}</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h4 class="footer-title">{{ __('front.contact') }}</h4>
                    <div class="about-widget">
                        <p>{{ config('mail.from.address', 'contact@ivoiretransferplayers.com') }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <h4 class="footer-title">{{ __('front.newsletter') }}</h4>
                    <form class="footer-subscribe" action="#" method="post" onsubmit="return false;">
                        <input type="text" class="form-input" placeholder="{{ __('front.your_name') }}">
                        <input type="email" class="form-input" placeholder="{{ __('front.your_email') }}">
                        <input type="submit" class="form-input" value="{{ __('front.send') }}">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-6">
                    <div class="copyright">
                        <p>&copy; {{ date('Y') }} <a href="{{ route('home', ['locale' => $locale]) }}">{{ config('app.name') }}</a>. {{ __('front.all_rights') }}</p>
                    </div>
                </div>
                <div class="col-md-8 col-sm-6">
                    <div class="text-right ft-bottom-right">
                        <div class="footer-bottom-share">
                            <ul>
                                @include('front.partials.social-links', ['variant' => 'footer'])
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
