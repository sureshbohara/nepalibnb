<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @include('partials.meta')
    <link rel="icon" href="{{ $setting->favicon ? asset('storage/' . $setting->favicon) : asset('default/noimage.png') }}" type="image/png" />
    @include('layouts.front.style')
    @yield('styles')
     
     <style>
      .goog-te-banner-frame,
      .goog-te-banner-frame.skiptranslate,
      iframe.goog-te-banner-frame {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        overflow: hidden !important;
        position: absolute !important;
        top: -9999px !important;
     }
    .skiptranslate {
        display: none !important;
    }
</style>

    <div id="google_translate_element" style="position: absolute; left: -9999px;z-index: -999999;"></div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,ne',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>
<body>
    <div class="wrapper">
        @include('layouts.front.header')
        <main>
            @yield('content')
        </main>
        @include('layouts.front.footer')
    </div>
    @include('layouts.front.scripts')
    @stack('scripts')
    <script>
        function changeLanguage(lang) {
            document.cookie = `googtrans=/en/${lang};path=/`;
            location.reload();
        }
    </script>
</body>
</html>