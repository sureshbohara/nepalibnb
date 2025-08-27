@extends('layouts.main')

@section('meta_title', ($category && $category->name ? $category->name : 'All') . ' Listings | Nepali BNB')
@section('meta_description', 'Find listings in ' . ($category && $category->name ? $category->name : 'various categories'))
@section('meta_keywords', ($category && $category->name ? $category->name . ', listings' : 'listings, search'))
@section('meta_robots', 'index, follow')

@section('content')
<style>
.header-part {
    padding: 10px 0;
}
.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        text-align: center;
    }
}
.map-container {
    position: sticky;
    top: 50px;
    height: calc(100vh - 120px);
    overflow: hidden;
}
.map-container > .card {
    height: 100%;
    display: flex;
    flex-direction: column;
}
#map {
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    flex-grow: 1;
    min-height: 0;
}
@media (max-width: 991px) {
    .map-container {
        position: static;
        height: auto;
        overflow: visible;
    }
}
.custom-marker .marker-pin {
    width: 20px;
    height: 20px;
    background-color: #ff6f61;
    border: 3px solid transparent;
    border-radius: 50%;
    position: relative;
    transition: all 0.2s ease;
    cursor: pointer;
}
.custom-marker .marker-pin:hover {
    border-color: #222;
}
.custom-marker .marker-pin::after {
    content: attr(data-name);
    position: absolute;
    top: -35px;
    left: 50%;
    transform: translateX(-50%);
    background: #333;
    color: #fff;
    font-size: 12px;
    padding: 4px 8px;
    white-space: nowrap;
    border-radius: 4px;
    opacity: 0;
    transition: opacity 0.2s ease;
    pointer-events: none;
    z-index: 9999;
}
.custom-marker .marker-pin:hover::after {
    opacity: 1;
}
.highlight {
    border: 2px solid #ff6f61;
    border-radius: 10px;
    transition: border 0.3s ease-in-out;
}
</style>

<section class="homes-section section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 listings-container">
                <header class="header-part">
                    <div class="header-content px-3">
                        <h5>{{ $listingsCount }} Homes in {{ $category ? $category->name : 'All locations' }}</h5>
                        <h6 class="text-muted">🏷️ Prices include all fees</h6>
                    </div>
                </header>

                <div class="row px-3">
                    @forelse ($listings as $listing)
                        <div id="listing-{{ $listing->id }}" class="col-md-4 col-6 mb-4">
                            <x-home-card :listing="$listing" altText="a vibrant urban stay" />
                        </div>
                    @empty
                        <div class="col-12 text-center">
                            <p>No listings found.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 px-3">
                    {{ $listings->withQueryString()->links() }}
                </div>
            </div>


            <div class="col-lg-4 d-none d-lg-block">
                <div class="map-container">
                    <div class="card p-4 mb-3 shadow-sm" style="border-radius: 12px;">
                        <h4 class="mb-3" style="color: var(--nepalibnb-secondary); font-weight: 600;">Location Map</h4>
                        <div id="map" style="width: 100%;"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const map = L.map('map', {
        scrollWheelZoom: false
    }).setView([27.5, 85.3], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    const locations = @json($mapLocationSidebar);
    const bounds = [];
    locations.forEach((loc, index) => {
        if (loc.lat && loc.lng) {
            const customIcon = L.divIcon({
                className: 'custom-marker',
                html: `<div class="marker-pin" data-name="${loc.name}"></div>`,
                iconSize: [30, 42],
                iconAnchor: [15, 42]
            });
            const marker = L.marker([loc.lat, loc.lng], { icon: customIcon }).addTo(map);
            bounds.push([loc.lat, loc.lng]);
            marker.on('click', () => {
                const card = document.getElementById('listing-' + loc.id);
                if (card) {
                    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    card.classList.add('highlight');
                    setTimeout(() => card.classList.remove('highlight'), 1500);
                }
            });
        }
    });
    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [50, 50] });
    }
    map.on('click', () => map.scrollWheelZoom.enable());
    map.on('mouseout', () => map.scrollWheelZoom.disable());
});
</script>
@endpush
