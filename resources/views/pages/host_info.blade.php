@extends('layouts.main')
@section('metaTitle', 'Become a Host | Nepali BNB')
@section('content')
<section class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold" style="color: var(--nepalibnb-primary); font-size: 30px;">
                Become a Host on <span style="color: var(--nepalibnb-secondary);">NepaliBNB</span>
            </h1>
            <p class="lead text-muted mt-3">
                Share your space, earn income, and connect with travelers from around the world.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white shadow rounded p-5">
                    <h3 class="fw-bold mb-4" style="color: var(--nepalibnb-primary);">Why Host with Us?</h3>
                    <ul class="list-unstyled text-secondary" style="font-size: 1rem; line-height: 1.9;">
                        <li><i class="fas fa-check-circle text-success me-2"></i>Earn extra income from your unused space</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i>Host on your own schedule — total flexibility</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i>Be part of Nepal’s growing tourism ecosystem</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i>We support you with promotion, tools, and safety features</li>
                    </ul>

                    <h3 class="fw-bold mt-5 mb-4" style="color: var(--nepalibnb-primary);">How It Works</h3>
                    <ol class="text-secondary" style="font-size: 1rem; line-height: 1.9;">
                        <li>Create your free account and check <strong>"I want to register as a host"</strong></li>
                        <li>List your property with descriptions, photos, and availability</li>
                        <li>Receive bookings and start earning — it's that easy!</li>
                    </ol>

                    <div class="text-center mt-5">
                        <a href="{{ route('front.register') }}" class="btn btn-host"
                           style="font-size: 1.1rem;">
                            Register as a Host
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
