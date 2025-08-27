@extends('layouts.main')

@section('meta_title', $metaTitle)
@section('meta_description', $metaDescription)
@section('meta_keywords', $metaKeywords)
@section('meta_robots', 'index, follow')

@section('meta')
    <!-- Open Graph & Twitter Meta Tags -->
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $listing->image }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
@endsection

@section('content')
    <section class="room-details">
        <div class="container my-4">
            @include('partials._gallery')
        </div>

        <div class="container">
            <div class="card">
                <div class="row g-0">
                    <div class="col-lg-7 p-4">
                        <div class="row">
                            @include('partials._details')
                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-12 mb-4" id="checkAvailability">
                                @include('partials._calendar')
                            </div>
                            <div class="col-lg-12 mb-4">
                                @include('partials._map')
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 col-sm-12">
                       <div class="sticky-booking p-4" style="background: #e7e8eb; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                          @include('partials._booking-form')
                      </div>
                   </div>

                </div>
            </div>

            <!-- Reviews -->
            <div class="row mt-3">
                <div class="col-lg-12 mb-4">
                    @include('partials._reviews')
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize FullCalendar
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 550,
                events: @json($calendarEvents ?? []),
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: ''
                },
                eventDisplay: 'block'
            });
            calendar.render();
            const map = L.map('room-map', {
                scrollWheelZoom: false,
                zoomControl: true,
                attributionControl: false
            }).setView([{{ $mapLocation['lat'] }}, {{ $mapLocation['lng'] }}], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
            const pinIcon = L.divIcon({
                className: 'custom-marker',
                html: `<div class="marker-pin" data-name="{{ $mapLocation['name'] }}"></div>`,
                iconSize: [30, 42],
                iconAnchor: [15, 42]
            });
            L.marker([{{ $mapLocation['lat'] }}, {{ $mapLocation['lng'] }}], { icon: pinIcon })
                .addTo(map)
                .bindPopup("{{ $mapLocation['name'] }}");
            map.on('click', () => map.scrollWheelZoom.enable());
            map.on('mouseout', () => map.scrollWheelZoom.disable());
        });
    </script>
    <style>
        .custom-marker .marker-pin {
            width: 20px;
            height: 20px;
            background-color: #ff6f61;
            border-radius: 50%;
            position: relative;
            cursor: pointer;
        }

        .custom-marker .marker-pin:hover {
            border: 3px solid #2c3e50;
        }

        .custom-marker .marker-pin::after {
            content: attr(data-name);
            position: absolute;
            top: -35px;
            left: 50%;
            transform: translateX(-50%);
            background: #2c3e50;
            color: #fff;
            font-size: 12px;
            padding: 4px 8px;
            white-space: nowrap;
            border-radius: 4px;
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        .custom-marker .marker-pin:hover::after {
            opacity: 1;
        }

        .sticky-booking {
        position: sticky;
        top: 100px;
        max-height: calc(100vh - 150px); 

        z-index: 10; 
    }


    </style>
@endpush
