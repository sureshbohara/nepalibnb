@extends('layouts.app')
@section('title', 'Amenity')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Amenity'" :subTitle="isset($amenity) ? 'Update Amenity' : 'Create Amenity'" :breadcrumbItems="['Dashboard', 'Amenity']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between btn-add py-1">
            <h6 class="mb-0 text-light">{{ isset($amenity) ? 'Update Amenity' : 'Create Amenity' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.amenities.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">
            <form id="amenityForm" method="POST" enctype="multipart/form-data" action="{{ isset($amenity) ? route('admin.amenities.update', $amenity->id) : route('admin.amenities.store') }}">
                @csrf
                @if(isset($amenity))
                    @method('PUT')
                @endif
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                        type="text" 
                                        name="name" 
                                        label="Amenity Name" 
                                        :value="old('name', isset($amenity) ? $amenity->name : '')"  
                                        cols="col-12"
                                        required
                                        placeholder="Enter Amenity Name"
                                    />
                                    <x-input-field 
                                        type="textarea" 
                                        name="excerpt" 
                                        label="Amenity Info" 
                                        :value="old('excerpt', isset($amenity) ? $amenity->excerpt : '')" 
                                        cols="col-12"
                                        rows="5"
                                        placeholder="Enter Amenity Info"
                                    />

                                    <div class="col-12">
                                        <h5>SEO Settings</h5>
                                    </div>

                                    <x-input-field 
                                        type="text" 
                                        name="meta_keywords" 
                                        label="Meta Keywords" 
                                        :value="old('meta_keywords', isset($amenity) ? $amenity->meta_keywords : '')"  
                                        cols="col-12"
                                        placeholder="e.g., amenity, feature, SEO, keywords"
                                    />

                                    <x-input-field 
                                        type="textarea" 
                                        name="meta_description" 
                                        label="Meta Description" 
                                        :value="old('meta_description', isset($amenity) ? $amenity->meta_description : '')"  
                                        cols="col-12"
                                        rows="3" 
                                        placeholder="e.g., Short SEO description for search engines"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="card border shadow-none h-100">
                            <div class="card-body">
                                <div class="row">
                                    <x-input-field 
                                        type="text" 
                                        name="font_icon" 
                                        label="Font Icon" 
                                        :value="old('font_icon', isset($amenity) ? $amenity->font_icon : '')"  
                                        cols="col-12"
                                        placeholder="e.g., fas fa-wifi"
                                    />

                                    <x-input-field 
                                        type="number" 
                                        name="order_level" 
                                        label="Order Level" 
                                        :value="old('order_level', isset($amenity) ? $amenity->order_level : '0')"  
                                        cols="col-12"
                                        min="0"
                                        placeholder="Enter Order Level"
                                    />

                                    <x-input-field 
                                        type="file" 
                                        name="image" 
                                        label="Amenity Image" 
                                        cols="col-md-12"
                                        accept="image/*"
                                        placeholder="Choose an Image"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($amenity) && $amenity->image ? Storage::url($amenity->image) : asset('default/noimage.png') }}" alt="Amenity Image" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>

                                    <x-input-field 
                                        type="select" 
                                        name="display_on" 
                                        label="Display On" 
                                        :options="[
                                            'default' => 'Default',
                                            'header' => 'Header',
                                            'home' => 'Home',
                                            'listing_details' => 'Listing Details',
                                        ]" 
                                        :value="old('display_on', isset($amenity) ? $amenity->display_on : '')" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                        placeholder="Choose a Display Location"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary">{{ isset($amenity) ? 'Save & Update' : 'Create & Save' }} Amenity</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('#amenityForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove(); 
            let formData = new FormData(this);
            let url = $(this).attr('action');
            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.amenities.index") }}';
                    }, 1000);
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, errors) {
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
@endpush
