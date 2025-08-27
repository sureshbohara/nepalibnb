@extends('layouts.app')
@section('title', 'Manage Availabilities')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Manage Availabilities'" :subTitle="$listing->title" :breadcrumbItems="['Dashboard', 'Properties']" />
    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
             <h6>Property: {{ $listing->title }}</h6>
             <a class="mb-0 btn btn-light" href="{{route('admin.listing.index')}}">
              <i class="bi bi-table"></i> View All Data
           </a>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <form id="availabilitiesForm" method="POST" action="{{ route('admin.listing.availabilities', $listing->id) }}">
                @csrf

                <div id="availabilitiesWrapper">
                    @foreach($availabilities as $index => $availability)
                        <div class="row availability-entry mb-2">
                            <div class="col-md-5">
                                <input type="date" name="availabilities[{{ $index }}][date]" class="form-control" value="{{ $availability->date }}" required>
                            </div>
                            <div class="col-md-5">
                                <select name="availabilities[{{ $index }}][status]" class="form-control" required>
                                    <option value="available" {{ $availability->status == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="booked" {{ $availability->status == 'booked' ? 'selected' : '' }}>Booked</option>
                                    <option value="blocked" {{ $availability->status == 'blocked' ? 'selected' : '' }}>Blocked</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-entry">×</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary mb-3" id="addAvailability">+ Add Availability</button>

                <div>
                    <button type="submit" class="btn btn-primary">Save Availabilities</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let counter = {{ $availabilities->count() }};

    const wrapper = document.getElementById('availabilitiesWrapper');
    const addBtn = document.getElementById('addAvailability');

    addBtn.addEventListener('click', () => {
        const entry = `
            <div class="row availability-entry mb-2">
                <div class="col-md-5">
                    <input type="date" name="availabilities[${counter}][date]" class="form-control" required>
                </div>
                <div class="col-md-5">
                    <select name="availabilities[${counter}][status]" class="form-control" required>
                        <option value="available">Available</option>
                        <option value="booked">Booked</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-entry">×</button>
                </div>
            </div>`;
        wrapper.insertAdjacentHTML('beforeend', entry);
        counter++;
    });

    wrapper.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-entry')) {
            e.target.closest('.availability-entry').remove();
        }
    });

    $('#availabilitiesForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let url = $(this).attr('action');

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                toastr.success(response.message || 'Availabilities saved.');
            },
            error: function(response) {
                if (response.responseJSON && response.responseJSON.errors) {
                    $.each(response.responseJSON.errors, function(field, msg) {
                        toastr.error(msg[0] || 'Invalid input');
                    });
                } else {
                    toastr.error(response.responseJSON?.message || 'Failed to process the request');
                }
            }
        });
    });
});
</script>
@endpush