@extends('layouts.main')
@section('meta_title', 'Login | Nepali BNB')
@section('content')
<section class="user-login inner-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-0 shadow-sm bg-white rounded overflow-hidden" style="box-shadow: var(--nepalibnb-shadow);">
                    <div class="col-md-6 p-5" style="background-color: #fbfbfb;">
                        <h4 class="mb-4" style="color: var(--nepalibnb-secondary);">
                            Log In to <span style="color: var(--nepalibnb-primary);">NepaliBNB</span>
                        </h4>

                        <form method="POST" action="{{ route('front.login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label" style="color: var(--nepalibnb-text-gray);">Email address</label>
                                <input type="email" id="email" name="email" class="form-control rounded-pill" placeholder="Enter your email" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label" style="color: var(--nepalibnb-text-gray);">Password</label>
                                <input type="password" id="password" name="password" class="form-control rounded-pill" placeholder="Enter your password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember" style="color: var(--nepalibnb-text-gray);">Remember Me</label>
                            </div>

                            <button type="submit" class="btn w-100" style="background-color: var(--nepalibnb-primary); color: var(--nepalibnb-white);">
                                Login
                            </button>

                            <div class="text-center mt-3">
                                <a href="" style="color: var(--nepalibnb-secondary);">Forgot your password?</a>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-6 p-5 d-flex flex-column justify-content-center" style="background-color: var(--nepalibnb-light-gray);">
                        <div class="text-center px-3">
                            <h5 class="mb-3" style="color: var(--nepalibnb-secondary);">New to NepaliBNB?</h5>
                            <p style="color: var(--nepalibnb-text-gray);">
                                Create your account to start booking unique places to stay or to host travelers.
                            </p>
                            <a href="{{ route('front.register') }}" class="btn mb-2 w-75"
                               style="border: 1px solid var(--nepalibnb-secondary); color: var(--nepalibnb-secondary); background-color: var(--nepalibnb-white);">
                                Sign Up
                            </a>

                            <hr class="my-4" style="width: 75%; margin: auto; border-color: var(--nepalibnb-text-gray);">

                            <h5 class="mt-3 mb-2" style="color: var(--nepalibnb-secondary);">Want to become a Host?</h5>
                            <p style="color: var(--nepalibnb-text-gray);">
                                Share your space and connect with travelers around the world. Becoming a host is easy and rewarding.
                            </p>
                            <a href="{{ route('front.register') }}" class="btn w-75"
                               style="border: 1px solid var(--nepalibnb-primary); color: var(--nepalibnb-primary); background-color: var(--nepalibnb-white);">
                                Register as Host
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection