@extends('layouts.app')
@section('title', 'System Host User')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Host User'" :subTitle="isset($host) ? 'Host Update' : 'Host Create'" :breadcrumbItems="['Dashboard', 'Host']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">{{ isset($host) ? 'Update System Host' : 'Create System Host' }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.host.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body w-100 bg-light p-2">

            <form id="userForm" method="POST" enctype="multipart/form-data" data-host-id="{{ $host->id ?? '' }}">@csrf
                @if(isset($host))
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
                                        label="Name" 
                                        :value="old('name', $host->name ?? '')"  
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="email" 
                                        name="email" 
                                        label="Email" 
                                        value="{{ old('email', $host->email ?? '') }}" 
                                        cols="col-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="password" 
                                        name="password" 
                                        label="Password" 
                                        value="" 
                                        cols="col-12"
                                        :required="!isset($host)"
                                    />

                                    <small class="text-muted mb-2">Password must be at least 8 characters long. Leave blank to keep unchanged during update.</small>

                                    <x-input-field 
                                        type="tel" 
                                        name="phone_number" 
                                        label="Phone Number" 
                                        placeholder="Enter phone number" 
                                        value="{{ old('phone_number', $host->phone_number ?? '') }}" 
                                        cols="col-12"
                                    />

                                    <x-input-field 
                                        type="textarea" 
                                        name="bio" 
                                        label="Bio" 
                                        placeholder="User Bio" 
                                        value="{{ old('bio', $host->bio ?? '') }}" 
                                        rows="5" 
                                        cols="col-12"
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
                                        type="select" 
                                        name="role" 
                                        label="Role" 
                                        :options="[
                                            '' => 'Select role',
                                            'guest' => 'Guest',
                                            'host' => 'Host',
                                        ]" 
                                        value="{{ old('role', $host->role ?? '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                        required
                                    />

                                    <x-input-field 
                                        type="file" 
                                        name="image" 
                                        label="Profile Image" 
                                        cols="col-md-12"
                                        accept="image/*"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <img src="{{ isset($host) && $host->image ? asset('storage/'.$host->image) : asset('default/noimage.png') }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                                    </div>

                                    <x-input-field 
                                        type="select" 
                                        name="is_verified" 
                                        label="Email Verified" 
                                        :options="[
                                            '' => 'Select status',
                                            '1' => 'Verified',
                                            '0' => 'Not Verified',
                                        ]" 
                                        value="{{ old('is_verified', isset($host) ? (int)$host->is_verified : '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                    />

                                    <x-input-field 
                                        type="select" 
                                        name="status" 
                                        label="Account Status" 
                                        :options="[
                                            '' => 'Select status',
                                            '1' => 'Active',
                                            '0' => 'Inactive',
                                        ]" 
                                        value="{{ old('status', isset($host) ? (int)$host->status : '') }}" 
                                        extraClass="form-select" 
                                        cols="col-md-12"
                                    />

                                    <div class="col-md-12 mt-3">
                                        <button type="submit" class="btn btn-primary w-100">
                                            {{ isset($host) ? 'Save & Update' : 'Create & Save' }} Host
                                        </button>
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
        $('#userForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let formData = new FormData(this);
            let url = $(this).data('host-id') 
                ? "{{ route('admin.host.update', ':id') }}".replace(':id', $(this).data('host-id')) 
                : "{{ route('admin.host.store') }}";

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field_name, error) {
                            $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                        });
                        toastr.error('Please correct the form errors.');
                    } else {
                        toastr.error(response.responseJSON?.message || 'Failed to process the request');
                    }
                }
            });
        });
    });
</script>

@endpush