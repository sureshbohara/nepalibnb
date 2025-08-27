@php
    use App\Models\Category;
    $navCat = Category::getCategories() ?? collect([]);
@endphp

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-3">
                <h5 class="text-light text-uppercase">Nepali BNB</h5>
                <p class="section-subtitle mb-3 text-light">
                    {{ $setting['info4'] ?? 'Welcome to Nepali BNB' }}
                </p>
                <div class="social-icons mt-3 d-flex align-items-center">
                    <span class="me-2 text-light fw-medium">Follow Us</span>
                    <a href="{{ $setting['facebook'] ?? '#' }}" class="ms-2 text-light" aria-label="Follow us on Facebook" title="Follow us on Facebook" rel="nofollow">
                        <i class="fa-brands fa-facebook"></i>
                    </a>
  
                    <a href="{{ $setting['instagram'] ?? '#' }}" class="ms-2 text-light" aria-label="Follow us on Instagram" title="Follow us on Instagram" rel="nofollow">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="{{ $setting['youtube'] ?? '#' }}" class="ms-2 text-light" aria-label="Follow us on YouTube" title="Follow us on YouTube" rel="nofollow">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    <a href="{{ $setting['tiktok'] ?? '#' }}" class="ms-2 text-light" aria-label="Follow us on TikTok" title="Follow us on TikTok" rel="nofollow">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-3 col-6 col-sm-6">
                <h5 class="text-light text-uppercase">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('front.home') }}" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> Home</a></li>
                    <li><a href="{{ route('front.about-us') }}" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> About Us</a></li>
                    <li><a href="{{ route('front.faqs') }}" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> FAQs</a></li>
                    @foreach(\App\Models\Page::active()->ordered()->where('display_on', 'footer_left')->select('id', 'name', 'slug')->get() as $data)
                    <li><a href="{{ route('front.cms', $data['slug']) }}" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> {{ $data['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>

             <div class="col-md-3 col-6 col-sm-6">
                <h5 class="text-light text-uppercase">Host Support</h5>
                <ul class="list-unstyled">
                    @foreach(\App\Models\Page::active()->ordered()->where('display_on', 'footer_right')->select('id', 'name', 'slug')->get() as $data)
                    <li><a href="{{ route('front.cms', $data['slug']) }}" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> {{ $data['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>


            <div class="col-md-3 col-12 col-sm-12">
                <h5 class="text-light text-uppercase">Become a Host</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> Create a Listing</a></li>
                    <li><a href="#" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> Host Dashboard</a></li>
                    <li><a href="#" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> Dynamic Pricing Tools</a></li>
                    <li><a href="#" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> Booking Management</a></li>
                    <li><a href="#" class="text-light text-decoration-none"><i class="fa-solid fa-caret-right me-2"></i> Guest Feedback</a></li>
                </ul>
            </div>

           
        </div>

        <hr class="bg-light mt-4">

        <div class="row mt-4 text-light">
            <div class="col-md-3 col-6 col-sm-6 contact-info mb-3">
                <p><i class="fa-solid fa-envelope me-2"></i> Email Address:</p>
                <h5><a href="mailto:{{ $setting['email'] ?? 'info@nepalibnb.com' }}" class="text-light text-decoration-none">{{ $setting['email'] ?? 'info@nepalibnb.com' }}</a></h5>
            </div>
            <div class="col-md-3 col-6 col-sm-6 contact-info mb-3">
                <p><i class="fa-solid fa-phone me-2"></i> Phone Number:</p>
                <h5><a href="tel:{{ $setting['phone'] ?? '+9779800000000' }}" class="text-light text-decoration-none">{{ $setting['phone'] ?? '+9779800000000' }}</a></h5>
            </div>
            <div class="col-md-3 col-6 col-sm-6 contact-info mb-3">
                <p><i class="fa-solid fa-clock me-2"></i> Working Hours:</p>
                <h5>{{ $setting['work_hours'] ?? 'Mon - Sat 9:00 AM - 7:00 PM' }}</h5>
            </div>
            <div class="col-md-3 col-6 col-sm-6 contact-info mb-3">
                <p><i class="fa-solid fa-map-marker-alt me-2"></i> Office Address:</p>
                <h5>{{ $setting['address'] ?? 'Kathmandu, Nepal' }}</h5>
            </div>
        </div>

        <hr class="bg-light mt-4">

        <div class="copyright text-center text-light">
            <p>{{ $setting['footer_copyright'] ?? '© ' . date('Y') . 'Nepali BNB. All rights reserved' }}</p>
        </div>
    </div>
</footer>


<div class="mobile-menu d-flex d-sm-none justify-content-around fixed-bottom bg-white border-top py-2" role="navigation">
    <a href="#offcanvasNav" aria-label="Open navigation menu" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav" class="active text-dark text-center">
        <i class="fa-solid fa-bars"></i><span class="d-block small">Menu</span>
    </a>
    @auth
    <a href="{{ Auth::user()->role === 'host' ? route('host.dashboard') : route('guest.dashboard') }}" aria-label="Host a property" class="text-dark text-center">
        <i class="fa-solid fa-house-user"></i><span class="d-block small">Host</span>
    </a>
    @else
    <a href="{{ route('front.login') }}" aria-label="Host a property" class="text-dark text-center">
        <i class="fa-solid fa-house-user"></i><span class="d-block small">Host</span>
    </a>
    @endauth
     <a href="#" aria-label="Search properties" class="mb-search-toggle text-dark text-center">
        <i class="fa-solid fa-magnifying-glass"></i><span class="d-block small">Search</span>
    </a>
    @auth
    <a href="{{ Auth::user()->role === 'guest' ? route('guest.dashboard') : route('host.dashboard') }}" class="text-dark text-center">
        <i class="fa-solid fa-user"></i><span class="d-block small">Guest</span>
    </a>
    @else
    <a href="{{ route('front.login') }}" class="text-dark text-center">
        <i class="fa-solid fa-user"></i><span class="d-block small">Guest</span>
    </a>
    @endauth
</div>

<!-- Offcanvas Navigation -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNav" aria-labelledby="offcanvasNavLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavLabel">Nepali BNB</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            @foreach ($navCat as $category)
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('search') && request()->query('category_slug') === $category->slug ? 'active' : '' }}"
                   href="{{ route('search', ['category_slug' => $category->slug]) }}"
                   {{ request()->routeIs('search') && request()->query('category_slug') === $category->slug ? 'aria-current="page"' : '' }}>
                    <i class="fa-solid fa-house me-2"></i> {{ $category->name }}
                </a>
            </li>
            @endforeach
        </ul>

        <div class="offcanvas-footer mt-4" role="contentinfo">
            <div class="row">
                <div class="col-12 contact-information">
                    <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i>Email Address:</p>
                    <h5 class="mb-3"><a href="mailto:{{ $setting['email'] ?? 'info@nepalibnb.com' }}" class="text-decoration-none">{{ $setting['email'] ?? 'info@nepalibnb.com' }}</a></h5>
                </div>
                <div class="col-12 contact-information">
                    <p class="mb-1"><i class="fa-solid fa-phone me-2"></i>Phone Number:</p>
                    <h5 class="mb-3"><a href="tel:{{ $setting['phone'] ?? '+9779800000000' }}" class="text-decoration-none">{{ $setting['phone'] ?? '+9779800000000' }}</a></h5>
                </div>
                <div class="col-12 contact-information">
                    <p class="mb-1"><i class="fa-solid fa-clock me-2"></i>Working Hours:</p>
                    <h5 class="mb-3">{{ $setting['work_hours'] ?? 'Mon - Sat 9:00 AM - 7:00 PM' }}</h5>
                </div>
                <div class="col-12 contact-information">
                    <p class="mb-1"><i class="fa-solid fa-map-marker-alt me-2"></i>Office Address:</p>
                    <h5>{{ $setting['address'] ?? 'Kathmandu, Nepal' }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>