@extends('layouts.main')
@section('metaTitle', 'Host Listing | Nepali BNB')
@section('content')
    <section class="section bg-light">
        <div class="container">
            <div class="card mb-1">
                <div class="card-header bg-danger d-flex align-items-center justify-content-between py-1">
                    <h6 class="mb-0 text-light">{{ isset($listing) ? 'Update Listing' : 'Create Listing' }}</h6>
                    <a class="mb-0 btn btn-light" href="{{ route('host.dashboard') }}">
                        <i class="bi bi-table"></i> View All Data
                    </a>
                </div>
                <div class="card-body w-100 bg-light p-2">
                    <div class="row">
                        <form id="listingForm" method="POST" enctype="multipart/form-data"
                              action="{{ isset($listing) ? route('host.listing.update', $listing->id) : route('host.listing.store') }}">
                            @csrf
                            @if(isset($listing))
                                @method('PUT')
                            @endif
                             

                             <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                             <input type="hidden" name="status" value="0">
                            <div class="row">
                                <!-- Left Section: Core Listing Details -->
                                <div class="col-lg-8 col-12">
                                    <div class="card shadow-none border h-100">
                                        <div class="card-body">
                                            <!-- Listing Title -->
                                            <x-input-field
                                                type="text"
                                                name="title"
                                                label="Listing Title"
                                                :value="old('title', $listing->title ?? '')"
                                                cols="col-12"
                                                required
                                                placeholder="e.g., Modern Beachfront Villa with Sunset Views"
                                            />

                                            <!-- Description -->
                                            <div class="mb-3 col-12">
                                                <label for="description" class="form-label">Full Description</label>
                                                <textarea
                                                    id="description"
                                                    name="description"
                                                    class="form-control"
                                                    placeholder="e.g., Spacious 3-bedroom villa with pool, ideal for family getaways"
                                                    rows="5"
                                                    style="margin-top: 1rem;">{{ old('description', $listing->description ?? '') }}</textarea>
                                            </div>

                                            <!-- House Rules -->
                                            <h5 class="mt-4">House Rules</h5>
                                            <p class="text-muted small mb-2">
                                                Add any specific house rules for guests. Click "Add House Rule" to add new ones.
                                            </p>
                                            <table class="table table-bordered" id="houseRulesTable">
                                                <thead>
                                                    <tr>
                                                        <th>Rule</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $houseRules = old('house_rules', $listing->house_rules ?? []);
                                                        if (is_string($houseRules)) {
                                                            $houseRules = json_decode($houseRules, true) ?? [];
                                                        }
                                                    @endphp
                                                    @foreach($houseRules as $rule)
                                                        <tr>
                                                            <td>
                                                                <input type="text" name="house_rules[]" class="form-control"
                                                                       value="{{ $rule }}" placeholder="e.g., No pets allowed" required>
                                                            </td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger removeRow" aria-label="Remove Rule">Remove</button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <button type="button" class="btn btn-success" id="addHouseRule">Add House Rule</button>

                                            <!-- Accommodations -->
                                            <h5 class="mt-5">Accommodation Details</h5>
                                            <p class="text-muted small mb-2">
                                                Add details like bedrooms, bathrooms, or other accommodations guests should know.
                                            </p>
                                            <table class="table table-bordered" id="accommodateTable">
                                                <thead>
                                                    <tr>
                                                        <th>Label</th>
                                                        <th>Value</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $accommodateInfo = old('accommodate', $listing->accommodate ?? []);
                                                        if (is_string($accommodateInfo)) {
                                                            $accommodateInfo = json_decode($accommodateInfo, true) ?? [];
                                                        }
                                                    @endphp
                                                    @foreach($accommodateInfo as $index => $config)
                                                        <tr>
                                                            <td>
                                                                <input type="text" name="accommodate[{{ $index }}][label]" class="form-control"
                                                                       value="{{ $config['label'] ?? '' }}" placeholder="e.g., Master Bedroom" required>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="accommodate[{{ $index }}][value]" class="form-control"
                                                                       value="{{ $config['value'] ?? '' }}" placeholder="e.g., 2" required>
                                                            </td>
                                                            <td>
                                                                <button type="button" class="btn btn-danger removeRow" aria-label="Remove Accommodation">Remove</button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <button type="button" class="btn btn-success" id="addAccommodate">Add New Accommodation</button>

                                            <!-- Amenities -->
                                            <div class="mb-3 mt-5">
                                                <h5>Amenities</h5>
                                                <p class="text-muted small mb-2">
                                                    Select all amenities available at your property.
                                                </p>
                                                <div class="d-flex flex-wrap gap-3">
                                                    @php
                                                        $selectedAmenities = old('amenities_id', isset($listing) ? $listing->amenities->pluck('id')->toArray() : []);
                                                    @endphp
                                                    @foreach($amenities as $amenity)
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                   name="amenities_id[]"
                                                                   value="{{ $amenity->id }}"
                                                                   id="amenity_{{ $amenity->id }}"
                                                                   {{ in_array($amenity->id, $selectedAmenities) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="amenity_{{ $amenity->id }}">
                                                                {{ $amenity->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <!-- SEO Settings -->
                                            <h5 class="mt-5 mb-3">SEO Settings (optional)</h5>
                                            <x-input-field
                                                type="text"
                                                name="meta_keywords"
                                                label="Meta Keywords"
                                                :value="old('meta_keywords', $listing->meta_keywords ?? '')"
                                                cols="col-12"
                                                placeholder="e.g., beach villa, family getaway, oceanfront"
                                            />
                                            <x-input-field
                                                type="textarea"
                                                name="meta_description"
                                                label="Meta Description"
                                                :value="old('meta_description', $listing->meta_description ?? '')"
                                                cols="col-12"
                                                rows="3"
                                                placeholder="e.g., Luxurious villa with ocean views, perfect for a relaxing family vacation"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Section: Additional Details -->
                                <div class="col-lg-4 col-12">
                                    <div class="card shadow-none border h-100">
                                        <div class="card-body">
                                            <!-- Category -->
                                            <div class="mb-3 col-12">
                                                <label class="form-label" for="category_id">Category <span class="text-danger">*</span></label>
                                                <select class="form-control" name="category_id" id="category_id" required>
                                                    <option value="" {{ old('category_id', $listing->category_id ?? '') === '' ? 'selected' : '' }}>
                                                        --- Select Category ---
                                                    </option>
                                                    @forelse($categories as $cat)
                                                        <option value="{{ $cat->id }}" {{ old('category_id', $listing->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                                          🔵  {{ $cat->name }}
                                                        </option>
                                                        @if($cat->children->isNotEmpty())
                                                            @foreach($cat->children as $subCat)
                                                                <option value="{{ $subCat->id }}" {{ old('category_id', $listing->category_id ?? '') == $subCat->id ? 'selected' : '' }}>
                                                                   &nbsp;&nbsp; ➡️{{ $subCat->name }}
                                                                </option>
                                                                @if($subCat->children->isNotEmpty())
                                                                    @foreach($subCat->children as $subSubCat)
                                                                        <option value="{{ $subSubCat->id }}" {{ old('category_id', $listing->category_id ?? '') == $subSubCat->id ? 'selected' : '' }}>
                                                                           &nbsp;&nbsp; &nbsp;&nbsp;➡️{{ $subSubCat->name }}
                                                                        </option>
                                                                    @endforeach
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    @empty
                                                        <option value="">No categories available</option>
                                                    @endforelse
                                                </select>
                                            </div>

                                            <!-- Listing Type -->
                                           <x-input-field 
                        type="select"
                        name="listing_type"
                        label="Listing Type"
                        :options="[
                            'Entire Home' => 'Entire Home',
                            'Private Room' => 'Private Room',
                            'Shared Room' => 'Shared Room'
                        ]"
                        :value="old('listing_type', $listing->listing_type ?? 'entire_home')"
                        cols="col-12"
                        placeholder="e.g., Entire Home"
                        required
                    />

                                            <!-- Address -->
                                            <x-input-field
                                                type="text"
                                                name="address"
                                                label="Street Address"
                                                :value="old('address', $listing->address ?? '')"
                                                cols="col-12"
                                                required
                                                placeholder="e.g., 456 Coastal Lane"
                                            />

                                            <!-- City and Province -->
                                            <div class="row">
                                                <x-input-field
                                                    type="select"
                                                    name="city"
                                                    label="City"
                                                    :options="$municipalities"
                                                    :value="old('city', $listing->city ?? '')"
                                                    cols="col-12"
                                                    required
                                                    placeholder="Select a city"
                                                />
                                                <x-input-field
                                                    type="select"
                                                    name="province"
                                                    label="Province"
                                                    :value="old('province', $listing->province ?? '')"
                                                    cols="col-12"
                                                    required
                                                    :options="[
                                                        'Koshi Province' => 'Koshi Province',
                                                        'Madhesh Province' => 'Madhesh Province',
                                                        'Bagmati Province' => 'Bagmati Province',
                                                        'Gandaki Province' => 'Gandaki Province',
                                                        'Lumbini Province' => 'Lumbini Province',
                                                        'Karnali Province' => 'Karnali Province',
                                                        'Sudurpashchim Province' => 'Sudurpashchim Province'
                                                    ]"
                                                />
                                            </div>

                                            <!-- Pricing -->
                                            <x-input-field
                                                type="number"
                                                name="new_price"
                                                label="Price (per night)"
                                                :value="old('new_price', $listing->new_price ?? '')"
                                                cols="col-12"
                                                step="0.01"
                                                required
                                                placeholder="e.g., 150.00"
                                            />
                                            <x-input-field
                                                type="number"
                                                name="cleaning_fee"
                                                label="Cleaning Fee (optional)"
                                                :value="old('cleaning_fee', $listing->cleaning_fee ?? '')"
                                                cols="col-12"
                                                step="0.01"
                                                placeholder="e.g., 30.00"
                                            />
                                            <x-input-field
                                                type="number"
                                                name="service_fee"
                                                label="Service Fee (optional)"
                                                :value="old('service_fee', $listing->service_fee ?? '')"
                                                cols="col-12"
                                                step="0.01"
                                                placeholder="e.g., 15.00"
                                            />

                                            <!-- Main Image -->
                                            <x-input-field
                                                type="file"
                                                name="image"
                                                label="Main Image"
                                                cols="col-12"
                                                accept="image/*"
                                                placeholder="e.g., High-resolution exterior photo"
                                            />
                                            <div class="col-md-12 mt-3">
                                                <img src="{{ $listing->image_url ?? asset('default/noimage.png') }}"
                                                     alt="Product Image"
                                                     class="img-fluid rounded preview"
                                                     style="max-width: 150px;">
                                            </div>

                                            <!-- Gallery Images -->
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Image Gallery (min 4)</label>
                                                <input type="file" class="form-control" name="gallery[]" multiple id="gallery">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Gallery Previews</label><br>
                                                @php
                                                    $galleryImages = isset($listing) && is_array($listing->gallery) ? $listing->gallery : [];
                                                @endphp
                                                @foreach($galleryImages as $index => $image)
                                                    <div class="gallery-image" style="position: relative; display: inline-block;">
                                                        <img src="{{ asset('storage/' . $image) }}" alt="Listing Gallery Image" width="85px" height="85px">
                                                        <button type="button"
                                                                class="btn btn-danger btn-sm delete-gallery-image"
                                                                data-image="{{ $image }}"
                                                                data-listing-id="{{ $listing->id ?? '' }}"
                                                                style="position: absolute; top: 0; right: 0; z-index: 1;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>

                                            
                                            <x-input-field
                                                type="select"
                                                name="cancellation_policy"
                                                label="Cancellation Policy"
                                                :options="['flexible' => 'Flexible', 'moderate' => 'Moderate', 'strict' => 'Strict']"
                                                :value="old('cancellation_policy', $listing->cancellation_policy ?? 'flexible')"
                                                cols="col-12"
                                                placeholder="e.g., Flexible"
                                            />

                                          
                                            <div class="form-check mt-3">
                                                <input type="hidden" name="instant_bookable" value="0">
                                                <input type="checkbox" name="instant_bookable" class="form-check-input" id="instant_bookable"
                                                       value="1" {{ old('instant_bookable', $listing->instant_bookable ?? false) ? 'checked' : '' }}
                                                       aria-label="Enable instant booking">
                                                <label class="form-check-label" for="instant_bookable">Enable Instant Booking</label>
                                                <small class="form-text text-muted mt-1">
                                                    When enabled, guests can book this listing instantly without approval.
                                                </small>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="col-12 mt-4">
                                                <button type="submit" class="btn btn-host  w-100">
                                                    {{ isset($listing) ? 'Update Listing' : 'Create Listing' }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Add Row for House Rules and Accommodations
            function addRow(tableId, type) {
                const table = document.getElementById(tableId).querySelector('tbody');
                const index = table.rows.length;
                let rowHtml = '';
                if (type === 'house') {
                    rowHtml = `
                        <tr>
                            <td>
                                <input type="text" name="house_rules[]" class="form-control" placeholder="e.g., No pets allowed" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger removeRow" aria-label="Remove Rule">Remove</button>
                            </td>
                        </tr>`;
                } else if (type === 'accommodate') {
                    rowHtml = `
                        <tr>
                            <td>
                                <input type="text" name="accommodate[${index}][label]" class="form-control" placeholder="e.g., Bathrooms" required>
                            </td>
                            <td>
                                <input type="text" name="accommodate[${index}][value]" class="form-control" placeholder="e.g., 2" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger removeRow" aria-label="Remove Accommodation">Remove</button>
                            </td>
                        </tr>`;
                }
                table.insertAdjacentHTML('beforeend', rowHtml);
            }

            // Event Listeners for Adding Rows
            document.getElementById('addHouseRule').addEventListener('click', function () {
                addRow('houseRulesTable', 'house');
            });

            document.getElementById('addAccommodate').addEventListener('click', function () {
                addRow('accommodateTable', 'accommodate');
            });

            // Remove Row
            document.addEventListener('click', function (e) {
                if (e.target && e.target.classList.contains('removeRow')) {
                    e.target.closest('tr').remove();
                }
            });

            // Form Submission
            $('#listingForm').on('submit', function (e) {
                e.preventDefault();
                $('.text-danger').remove();
                const formData = new FormData(this);
                const url = $(this).attr('action');

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        toastr.success(response.message);
                        setTimeout(() => {
                            window.location.href = '{{ route("host.dashboard") }}';
                        }, 1000);
                    },
                    error: function (xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function (field, errors) {
                                $('[name="' + field + '"]').after('<span class="text-danger">' + errors.join(', ') + '</span>');
                            });
                            toastr.error('Please correct the form errors.');
                        } else {
                            toastr.error(xhr.responseJSON?.message || 'Failed to process the request');
                        }
                    }
                });
            });
        });
    </script>



    <script type="text/javascript">
  $(document).on('click', '.delete-gallery-image', function () {
    if (!confirm('Are you sure you want to delete this image?')) return;
    const imageName = $(this).data('image');
    const pId = $(this).data('listing-id');
    const button = this;
    $.ajax({
      type: 'POST',
      url: '/host/listing/' + pId + '/delete-gallery',
      data: {
        image: imageName,
        _token: "{{ csrf_token() }}"
    },
    success: function (response) {
        if (response.status === 200 || response.message === 'Image deleted successfully') {
          toastr.success(response.message);
          $(button).closest('.gallery-image').remove();
      } else {
          toastr.error(response.message);
      }
  },
  error: function () {
    toastr.error('An error occurred while deleting the image.');
}
});
});
</script>


@endpush