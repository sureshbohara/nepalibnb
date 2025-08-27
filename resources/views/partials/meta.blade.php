<title>@yield('meta_title', $setting->meta_title ?? config('app.name'))</title>
<meta name="description" content="@yield('meta_description', $setting->meta_description ?? '')">
<meta name="keywords" content="@yield('meta_keywords', $setting->meta_keywords ?? '')">
<meta name="author" content="{{ $setting->meta_author ?? 'Site Author' }}">
<meta name="robots" content="@yield('meta_robots', 'index, follow')">

{{-- Open Graph --}}
<meta property="og:title" content="@yield('meta_title', $setting->meta_title ?? config('app.name'))" />
<meta property="og:description" content="@yield('meta_description', $setting->meta_description ?? '')" />
<meta property="og:image" content="@yield('meta_image', asset('images/' . ($setting->favicon ?? 'default/logo.png')))" />
<meta property="og:url" content="{{ url()->current() }}" />
<meta property="og:type" content="@yield('meta_type', 'website')" />

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="@yield('meta_title', $setting->meta_title ?? config('app.name'))" />
<meta name="twitter:description" content="@yield('meta_description', $setting->meta_description ?? '')" />
<meta name="twitter:image" content="@yield('meta_image', asset('images/' . ($setting->favicon ?? 'default/logo.png')))" />
