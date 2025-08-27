@php
    $userFavorites = auth()->check() ? auth()->user()->favoriteListings->pluck('id')->toArray() : [];
@endphp

<article class="home-card" role="group" aria-roledescription="carousel item" aria-label="{{ $listing->title }}">
  <div class="home-card-image" style="position: relative;">
    <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}, {{ $altText ?? '' }}" loading="lazy" />
    <span class="home-badge">Guest Favorite</span>
    <button
      type="button"
      class="home-favorite"
      aria-label="{{ in_array($listing->id, $userFavorites) ? 'Remove ' : 'Add ' }}{{ $listing->title }} to favorites"
      aria-pressed="{{ in_array($listing->id, $userFavorites) ? 'true' : 'false' }}"
      data-listing-id="{{ $listing->id }}"
      data-listing-title="{{ $listing->title }}"
      style="position: absolute; top: 10px; right: 10px; background: transparent; border: none; cursor: pointer;"
    >
      <i class="fa-solid fa-heart {{ in_array($listing->id, $userFavorites) ? 'text-danger' : 'text-muted' }}" aria-hidden="true"></i>
    </button>
  </div>

  <a href="{{ route('room.details', $listing->slug) }}" class="home-card-link" aria-label="View details for {{ $listing->title }}">
    <div class="home-card-body">
      <h3 class="home-card-title">{{ $listing->title }}</h3>
      <p class="home-card-price">
        NPR.{{ number_format($listing->new_price, 2) }} for / per night .⭐ {{ number_format($listing->reviews_avg_rating, 1) }}

      </p>
    </div>
  </a>
</article>
