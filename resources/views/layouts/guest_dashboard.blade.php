@extends('layouts.main')

@section('meta_title', 'Guest Dashboard | Nepali BNB')
@section('meta_description', 'Manage your bookings, saved listings, and profile on Nepali BNB.')
@section('meta_keywords', 'NepaliBNB, guest dashboard, bookings, saved listings, account management')
@section('meta_image', asset('default/banner_home.jpg'))
@section('meta_robots', 'index, follow')

@section('content')
    <section id="dashboard" class="user-dashboard inner-section py-5" aria-labelledby="dashboard-heading">
        <div class="container-fluid">
            <div class="row g-4">
                <!-- Sidebar -->
                <aside class="col-lg-3" aria-label="User Dashboard Sidebar">
                    @include('partials._guest_sidebar')
                </aside>

                <!-- Main Content -->
                <main class="col-lg-9">
                    <div class="tab-content" id="dashboard-tabContent">
                        <!-- Profile Tab -->
                        <section class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                            @include('partials._profile_form')
                        </section>

                        <!-- Bookings Tab -->
                        <section class="tab-pane fade" id="bookings" role="tabpanel" aria-labelledby="bookings-tab" tabindex="0">
                            <div class="card shadow-sm border-0 p-4">
                                <h4 class="mb-4">
                                    <i class="fas fa-calendar-check me-2 text-success"></i> Your Bookings
                                </h4>
                                <div class="row g-3">
                                    @forelse ($bookings as $booking)
                                        <article class="col-md-4 mb-3" aria-label="Booking: {{ $booking->listing->title }}">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <img src="{{ $booking->listing->image_url }}" class="card-img-top" alt="{{ $booking->listing->title }}" loading="lazy">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{ $booking->listing->title }}</h5>
                                                    <p class="text-muted mb-2">{{ $booking->listing->city }}, {{ $booking->listing->country ?? 'N/A' }}</p>
                                                    <p class="small mb-3">
                                                        <strong>Check-in:</strong> {{ $booking->check_in->format('M d, Y') }}<br>
                                                        <strong>Check-out:</strong> {{ $booking->check_out->format('M d, Y') }}<br>
                                                        <strong>Status:</strong>
                                                        <span class="badge {{ $booking->status === 'Completed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                            {{ $booking->status }}
                                                        </span>
                                                    </p>
                                                    <a href="{{ route('room.details', $booking->listing->slug) }}" class="btn btn-host">View Details</a>
                                                </div>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted text-center">No bookings found.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                        <!-- Favorites Tab -->
                        <section class="tab-pane fade" id="favorites" role="tabpanel" aria-labelledby="favorites-tab" tabindex="0">
                            <div class="card shadow-sm border-0 p-4">
                                <h4 class="mb-4">
                                    <i class="fas fa-heart me-2 text-danger"></i> Your Favorites
                                </h4>
                                <div class="row g-3">
                                    @forelse ($favorites as $favorite)
                                        <article class="col-md-4 mb-3" aria-label="Favorite listing: {{ $favorite->title }}">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <img src="{{ $favorite->image_url }}" class="card-img-top" alt="{{ $favorite->title }}" loading="lazy">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{ $favorite->title }}</h5>
                                                    <p class="text-muted mb-2">{{ $favorite->city }}, {{ $favorite->country ?? 'N/A' }}</p>
                                                    <a href="{{ route('room.details', $favorite->slug) }}" class="btn btn-host">View Details</a>
                                                </div>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted text-center">You have no favorite listings.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                        <!-- Host Tab -->
                        <section class="tab-pane fade" id="host" role="tabpanel" aria-labelledby="host-tab" tabindex="0">
                            <div class="card shadow-sm border-0 p-4">
                                <h4 class="mb-4">
                                    <i class="fas fa-home me-2 text-info"></i> Become a Host
                                </h4>
                                <p class="mb-3">
                                    Start listing your property and earn by hosting travelers on Nepali BNB.
                                </p>
                                <ul class="mb-3" style="padding-left: 20px;">
                                    <li>Click the button below to switch your account role from <strong>Guest</strong> to <strong>Host</strong>.</li>
                                    <li>After switching, you’ll be redirected to the Host Dashboard.</li>
                                    <li>Complete your host profile and start adding your property listings.</li>
                                    <li>Manage your listings, bookings, and interact with guests easily.</li>
                                </ul>
                                <form action="{{ route('guest.become.host') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn app-btn d-flex align-items-center">
                                        <i class="fas fa-plus me-2"></i> List Your Property
                                    </button>
                                </form>
                            </div>
                        </section>

                        <!-- Change Password Tab -->
                        <section class="tab-pane fade" id="change_password" role="tabpanel" aria-labelledby="change_password-tab" tabindex="0">
                            @include('partials._change_password')
                        </section>

                        <!-- Chat Tab -->
                        <section class="tab-pane fade" id="chat" role="tabpanel" aria-labelledby="chat-tab" tabindex="0">
                            @include('chat._chat_index', ['getUser' => $getUser])
                        </section>
                    </div>
                </main>
            </div>
        </div>
    </section>

    <style>
        .user-dashboard .nav-link {
            border-radius: 0.5rem;
            padding: 10px 15px;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .user-dashboard .nav-link.active {
            background-color: var(--nepalibnb-primary);
            color: #fff;
        }

        .user-dashboard .nav-link:hover:not(.active) {
            background-color: #f8d7da;
            color: var(--nepalibnb-primary);
        }

        .user-dashboard .card {
            border-radius: 1rem;
        }

        .text-primary {
            color: rgb(43, 72, 137) !important;
        }
    </style>
@endsection