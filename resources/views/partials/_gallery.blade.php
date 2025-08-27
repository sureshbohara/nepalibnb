@php
    $mainImage = $listing->image_url;
    $gallery = is_array($listing->gallery) ? $listing->gallery : [];
    $galleryCount = count($gallery);
@endphp

<div class="row g-2 align-items-stretch gallery-container" style="min-height: 400px;">
    <div class="col-12 col-md-6 d-flex">
        <a data-fancybox="gallery" href="{{ $mainImage }}">
            <img src="{{ $mainImage }}" alt="Featured Image"
                 class="img-fluid rounded w-100 object-fit-cover main-gallery-image"
                 loading="lazy"
                 style="height: 100%; object-fit: cover;">
        </a>
    </div>
    <div class="col-12 col-md-6 d-flex flex-column">
        {{-- Desktop Thumbnails --}}
        <div class="row g-2 d-none d-md-flex flex-grow-1">
            @foreach(array_slice($gallery, 0, 4) as $index => $photo)
                <div class="col-6 position-relative gallery-thumb-container">
                    <a data-fancybox="gallery" href="{{ asset('storage/' . $photo) }}">
                        <img src="{{ asset('storage/' . $photo) }}"
                             alt="Gallery Image {{ $index + 1 }}"
                             class="img-fluid rounded w-100 object-fit-cover gallery-thumb"
                             loading="lazy"
                             style="height: 100%; object-fit: cover;">
                    </a>

                    @if($index === 3 && $galleryCount > 4)
                        <a href="#fullGalleryModal" data-bs-toggle="modal"
                           class="gallery-overlay"
                           role="button">
                            Show all photos
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Mobile Carousel --}}
        <div class="d-md-none flex-grow-1">
            <div id="galleryCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                <div class="carousel-inner h-100">
                    @foreach($gallery as $index => $photo)
                        <div class="carousel-item h-100 {{ $index === 0 ? 'active' : '' }}">
                            <a data-fancybox="gallery" href="{{ asset('storage/' . $photo) }}">
                                <img src="{{ asset('storage/' . $photo) }}"
                                     alt="Gallery Image {{ $index + 1 }}"
                                     class="d-block w-100 h-100 rounded object-fit-cover"
                                     loading="lazy"
                                     style="object-fit: cover;">
                            </a>

                            @if($index === 3 && $galleryCount > 4)
                                <a href="#fullGalleryModal" data-bs-toggle="modal"
                                   class="carousel-overlay"
                                   role="button">
                                    Show all photos
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button"
                        data-bs-target="#galleryCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button"
                        data-bs-target="#galleryCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>


@if($galleryCount > 4)
<div class="modal fade" id="fullGalleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">All Photos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row g-3">
                @foreach($gallery as $index => $photo)
                    <div class="col-md-3 col-sm-4 col-6">
                        <a data-fancybox="gallery" href="{{ asset('storage/' . $photo) }}">
                            <img src="{{ asset('storage/' . $photo) }}"
                                 class="img-fluid rounded"
                                 alt="Gallery Image {{ $index + 1 }}"
                                 loading="lazy" />
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<style>
    .gallery-overlay,
    .carousel-overlay {
        background-color: rgba(0, 0, 0, 0.5);
        font-weight: bold;
        font-size: 1rem;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s ease;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        color: #fff;
        display: flex !important;
        align-items: center;
        justify-content: center;
        text-align: center;
        user-select: none;
    }

    .gallery-overlay:hover,
    .carousel-overlay:hover {
        background-color: rgba(0, 0, 0, 0.7);
    }

    .carousel-inner img {
        max-height: 400px;
    }

    .modal-body img {
        height: 200px;
        object-fit: cover;
    }
</style>


