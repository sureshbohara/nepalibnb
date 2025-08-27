@extends('layouts.main')

@section('meta_title', 'Host Dashboard | Nepali BNB')
@section('meta_description', 'Manage your properties, bookings, and profile on Nepali BNB.')
@section('meta_keywords', 'NepaliBNB, host dashboard, property management, bookings, account management')
@section('meta_image', asset('default/banner_home.jpg'))
@section('meta_robots', 'index, follow')

@section('content')
    <section id="dashboard" class="user-dashboard inner-section py-5" aria-labelledby="dashboard-heading">
        <div class="container-fluid">
            <div class="row g-4">
                <!-- Sidebar -->
                <aside class="col-lg-3" aria-label="Host Dashboard Sidebar">
                    @include('partials._host_sidebar')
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
                                    <i class="fas fa-calendar-check me-2 text-primary" aria-hidden="true"></i> Bookings for Your Listings
                                </h4>
                                <div class="row g-3">
                                    @forelse ($bookings as $booking)
                                        <article class="col-md-4 mb-3" aria-label="Booking for {{ $booking->listing->title }}">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <img src="{{ $booking->listing->image_url }}" class="card-img-top" alt="{{ $booking->listing->title }}" loading="lazy">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{ $booking->listing->title }}</h5>
                                                    <p class="text-muted mb-2">{{ $booking->listing->city }}, {{ $booking->listing->province ?? 'N/A' }}</p>
                                                    <p class="small mb-3">
                                                        <strong>Guest:</strong> {{ $booking->user->name }}<br>
                                                        <strong>Check-in:</strong> {{ $booking->check_in->format('M d, Y') }}<br>
                                                        <strong>Check-out:</strong> {{ $booking->check_out->format('M d, Y') }}<br>
                                                        <strong>Guests:</strong> {{ $booking->guests }}<br>
                                                        <strong>Total Price:</strong> ${{ $booking->total_price }}<br>
                                                        <strong>Status:</strong>
                                                        <span class="badge {{ $booking->status === 'confirmed' ? 'bg-success' : 'bg-warning' }}">
                                                            {{ ucfirst($booking->status) }}
                                                        </span>
                                                    </p>
                                                    <a href="{{ route('room.details', $booking->listing->slug) }}" class="btn btn-outline-primary btn-sm">View Listing</a>
                                                </div>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted text-center">No bookings for your listings yet.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                        <!-- Favorites Tab -->
                        <section class="tab-pane fade" id="favorites" role="tabpanel" aria-labelledby="favorites-tab" tabindex="0">
                            <div class="card shadow-sm border-0 p-4">
                                <h4 class="mb-4">
                                    <i class="fas fa-heart me-2 text-danger" aria-hidden="true"></i> Guests Who Favorited Your Listings
                                </h4>
                                <div class="row g-3">
                                    @forelse ($favoritedListings as $listing)
                                        <article class="col-md-4 mb-3" aria-label="Favorited listing: {{ $listing->title }}">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <img src="{{ $listing->image_url }}" class="card-img-top" alt="{{ $listing->title }}" loading="lazy">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{ $listing->title }}</h5>
                                                    <p class="text-muted mb-2">{{ $listing->city }}, {{ $listing->province ?? 'N/A' }}</p>
                                                    <p class="small mb-3">
                                                        <strong>Favorited by:</strong>
                                                        @foreach ($listing->favoritedByUsers as $user)
                                                            {{ $user->name }}{{ !$loop->last ? ', ' : '' }}
                                                        @endforeach
                                                    </p>
                                                    <a href="{{ route('room.details', $listing->slug) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                                                </div>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted text-center">None of your listings have been favorited by guests yet.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                        <!-- Listings Tab -->
                        <section class="tab-pane fade" id="listings" role="tabpanel" aria-labelledby="listings-tab" tabindex="0">
                            <div class="card shadow-sm border-0 p-4">
                                <h4 class="mb-4">
                                    <i class="fas fa-home me-2 text-primary" aria-hidden="true"></i> Manage Your Listings
                                </h4>
                                <div class="mb-3 text-end">
                                    <a href="{{ route('host.listing.create') }}" class="btn btn-primary d-inline-flex align-items-center">
                                        <i class="fas fa-plus me-2" aria-hidden="true"></i> Add New Listing
                                    </a>
                                </div>
                                <div class="row g-3">
                                    @forelse ($listings as $listing)
                                        <article class="col-md-4 mb-3" aria-label="Listing: {{ $listing->title }}">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <img src="{{ $listing->image_url }}" sizes="(max-width: 600px) 480px, 800px" class="card-img-top" alt="{{ $listing->title }}" loading="lazy">
                                                <div class="card-body d-flex flex-column justify-content-between">
                                                    <div>
                                                        <h5 class="card-title">{{ $listing->title }}</h5>
                                                        <p class="text-muted mb-2">{{ $listing->city }}, {{ $listing->province ?? 'N/A' }}</p>
                                                        <p class="small mb-3">
                                                            <strong>Price:</strong> ${{ $listing->new_price }}/night<br>
                                                            <strong>Status:</strong>
                                                            <span class="badge {{ $listing->status ? 'bg-success' : 'bg-secondary' }}">
                                                                {{ $listing->status ? 'Active' : 'Inactive' }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <a href="{{ route('host.listing.edit', $listing->id) }}" class="btn btn-sm btn-outline-primary" aria-label="Edit listing {{ $listing->title }}">Edit</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted text-center">No listings found. Start by adding a new listing!</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                        <!-- Reviews Tab -->
                        <section class="tab-pane fade" id="review" role="tabpanel" aria-labelledby="review-tab" tabindex="0">
                            <div class="card h-100 p-4" style="box-shadow: var(--nepalibnb-shadow);">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4 class="mb-0" style="color: var(--nepalibnb-secondary); font-weight: 600;">Guest Reviews</h4>
                                </div>

                                @php
                                    function initials($name) {
                                        $parts = explode(' ', $name);
                                        return collect($parts)->map(fn($p) => strtoupper(substr($p, 0, 1)))->implode('');
                                    }
                                @endphp

                                @forelse ($reviews as $review)
                                    <div class="mb-4 pb-3 border-bottom d-flex align-items-start">
                                        <div class="avatar-circle me-3 flex-shrink-0">
                                            {{ initials($review->name) }}
                                        </div>
                                        <div>
                                            <h5 class="mb-1" style="font-weight: 600; color: var(--nepalibnb-primary);">{{ $review->name }}</h5>
                                            <p class="mb-1 text-muted" style="font-size: 0.85rem;">{{ $review->address }}</p>
                                            <div class="mb-1">
                                                @for ($i = 0; $i < 5; $i++)
                                                    <i class="fa {{ $i < $review->rating ? 'fa-star' : 'fa-star-o' }}" style="color: {{ $i < $review->rating ? '#ffc107' : '#ddd' }};"></i>
                                                @endfor
                                            </div>
                                            <p class="mb-0" style="font-size: 0.95rem; color: var(--nepalibnb-text-gray); font-style: italic;">
                                                "{{ $review->review }}"
                                            </p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No reviews yet.</p>
                                @endforelse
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
    </style>
@endsection
