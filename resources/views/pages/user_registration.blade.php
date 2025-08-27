@extends('layouts.main')
@section('meta_title', 'Sign Up | Nepali BNB')
@section('content')
<section class="user-register inner-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11 shadow rounded overflow-hidden" style="box-shadow: var(--nepalibnb-shadow);">
                <div class="row g-0">
                    <div class="col-md-7 p-4">
                        <h2 class="mb-4 fw-bold" style="color: var(--nepalibnb-secondary);">
                            Create Your <span style="color: var(--nepalibnb-primary);">NepaliBNB</span> Account
                        </h2>

                        <form method="POST" action="{{ route('front.register') }}">
                            @csrf
                            <div class="row mb-4">
                                <div class="col-lg-6 col-12">
                                    <label for="name" class="form-label fw-semibold text-secondary">Full Name</label>
                                    <input type="text" id="name" name="name" 
                                        class="form-control rounded-pill @error('name') is-invalid @enderror" 
                                        placeholder="Enter your full name" value="{{ old('name') }}" required autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 col-12">
                                    <label for="phone_number" class="form-label fw-semibold text-secondary">Phone Number</label>
                                    <input type="tel" id="phone_number" name="phone_number" 
                                        class="form-control rounded-pill @error('phone_number') is-invalid @enderror" 
                                        placeholder="Enter your phone number" value="{{ old('phone_number') }}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-12 col-12">
                                    <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                                    <input type="email" id="email" name="email" 
                                        class="form-control rounded-pill @error('email') is-invalid @enderror" 
                                        placeholder="example@domain.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-6 col-12">
                                    <label for="address" class="form-label fw-semibold text-secondary">Address</label>
                                    <input type="text" id="address" name="address" 
                                        class="form-control rounded-pill @error('address') is-invalid @enderror" 
                                        placeholder="Enter your address" value="{{ old('address') }}" required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 col-12">
                                    <label for="city" class="form-label fw-semibold text-secondary">City</label>
                                    <input type="text" id="city" name="city" 
                                        class="form-control rounded-pill @error('city') is-invalid @enderror" 
                                        placeholder="Enter your city" value="{{ old('city') }}" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-6 col-12">
                                    <label for="state" class="form-label fw-semibold text-secondary">State</label>
                                    <input type="text" id="state" name="state" 
                                        class="form-control rounded-pill @error('state') is-invalid @enderror" 
                                        placeholder="Enter your state" value="{{ old('state') }}" required>
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 col-12">
                                    <label for="country" class="form-label fw-semibold text-secondary">Country</label>
                                    <input type="text" id="country" name="country" 
                                        class="form-control rounded-pill @error('country') is-invalid @enderror" 
                                        placeholder="Enter your country" value="{{ old('country') }}" required>
                                    @error('country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-6 col-12">
                                    <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                                    <input type="password" id="password" name="password" 
                                        class="form-control rounded-pill @error('password') is-invalid @enderror" 
                                        placeholder="Create a strong password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-lg-6 col-12">
                                    <label for="password_confirmation" class="form-label fw-semibold text-secondary">Confirm Password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" 
                                        class="form-control rounded-pill" placeholder="Confirm your password" required>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-12 col-12">
                                    <div class="form-check">
                                        <input type="checkbox" id="is_host" name="is_host" value="1" 
                                            class="form-check-input" {{ old('is_host') ? 'checked' : '' }}>
                                        <label for="is_host" class="form-check-label fw-semibold text-secondary">
                                            I want to register as a <span style="color: var(--nepalibnb-primary);">Host</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-12 col-12">
                                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold" 
                                        style="background-color: var(--nepalibnb-primary); border:none; font-size: 1.1rem;">
                                        Sign Up
                                    </button>
                                </div>
                            </div>

                            <p class="text-center mt-4 text-muted">
                                Already have an account? 
                                <a href="{{ route('front.login') }}" class="text-primary fw-semibold text-decoration-underline">
                                    Login here
                                </a>
                            </p>
                        </form>
                    </div>

                    <div class="col-md-5 bg-light p-5 d-flex flex-column justify-content-center">
                        <h3 class="mb-4 fw-bold" style="color: var(--nepalibnb-primary);">Why Join NepaliBNB?</h3>

                        <div class="mb-4">
                            <h5 class="fw-semibold text-secondary mb-3">How to Register</h5>
                            <ol class="ps-3 text-secondary" style="line-height: 1.8; font-size: 1rem;">
                                <li>Fill in your personal details above.</li>
                                <li>Select if you want to be a Host to list your property.</li>
                                <li>Submit the form to create your account.</li>
                                <li>Verify your email via confirmation link sent to your inbox.</li>
                                <li>Start booking or hosting awesome stays!</li>
                            </ol>
                        </div>

                        <div>
                            <h5 class="fw-semibold text-secondary mb-3">Benefits</h5>
                            <ul class="ps-3 text-secondary" style="line-height: 1.8; font-size: 1rem; list-style: none;">
                                <li><strong>Guests:</strong> Discover unique stays across Nepal & beyond.</li>
                                <li><strong>Hosts:</strong> Earn extra income by sharing your space.</li>
                                <li><strong>Secure & Trusted:</strong> Our platform safeguards your experience.</li>
                            </ul>
                        </div>

                        <div class="mt-4 text-center">
                            <a href="{{ route('front.host') }}" class="btn btn-host"
                               style="border-width: 2px;">
                                Learn More About Hosting
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .btn-primary:hover {
        background-color: #2d7aeb !important;
        transition: background-color 0.3s ease;
    }
    .btn-outline-primary:hover {
        background-color: var(--nepalibnb-primary);
        color: white !important;
        transition: background-color 0.3s ease;
    }
    input:focus {
        border-color: var(--nepalibnb-primary);
        box-shadow: 0 0 6px var(--nepalibnb-primary);
        outline: none;
        transition: box-shadow 0.3s ease;
    }
</style>
@endsection