@php
    use App\Models\Category;
    $navCat = Category::getCategories();
@endphp

<nav class="navbar navbar-expand-lg fixed-top" aria-label="Main navigation">
    <div class="container">
        <a class="navbar-brand" href="{{ route('front.home') }}">
            <img src="{{ $setting->logo ? asset('storage/' . $setting->logo) : asset('default/noimage.png') }}" alt="NepaliBNB Logo">
        </a>

        <a href="#" class="btn app-btn d-block d-lg-none ms-2">
            <i class="fa-solid fa-mobile-alt me-2"></i> Get the App
        </a>

      

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="nav nav-tabs ms-auto">
                @foreach ($navCat as $category)
                    <li class="nav-item">
                        <a 
                            class="nav-link{{ request()->routeIs('search') && request()->category_slug == $category->slug ? ' active' : '' }}" 
                            href="{{ route('search', ['category_slug' => $category->slug]) }}"
                        >
                            <i class="{{ $category->font_icon }} me-1"></i>
                            <span class="d-none d-md-inline">{{ $category->name }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="navbar-actions ms-3">
                <a href="{{ route('front.login') }}" class="btn btn-host d-none d-md-inline-flex">
                    Become a Host
                </a>

                <a href="#" class="btn app-btn d-none d-md-inline-flex">
                    Get the App
                </a>

                @auth
                    <a 
                        href="{{ Auth::user()->role === 'host' ? route('host.dashboard') : route('guest.dashboard') }}" 
                        class="btn search-toggle" 
                        aria-label="User menu"
                    >
                        <i class="fa-solid fa-user-circle"></i>
                    </a>
                @else
                    <a href="{{ route('front.login') }}" class="btn search-toggle" aria-label="User menu">
                        <i class="fa-solid fa-sign-in-alt"></i>
                    </a>
                @endauth

                <div class="dropdown ms-2">
                    <button class="btn search-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Language menu">
                        <i class="fa-solid fa-globe"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item notranslate" href="javascript:void(0)" onclick="changeLanguage('en')">
                                English (EN)
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item notranslate" href="javascript:void(0)" onclick="changeLanguage('ne')">
                                नेपाली (NP)
                            </a>
                        </li>
                    </ul>
                  
                </div>
            </div>
        </div>
    </div>
</nav>