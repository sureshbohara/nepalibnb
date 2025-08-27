@extends('layouts.app')
@section('title', 'Booking')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'System Manage'" :subTitle="'Booking List'" :breadcrumbItems="['Dashboard', 'Booking']" />

    <div class="card mb-1">

        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Booking List</h6>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                  @include('admin.booking.table')  
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')

@push('scripts')
<script>
$(document).ready(function() {
    $('.status-type').on('change', function() {
        $.ajax({
            url: '{{ route("admin.booking.status-type") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: $(this).data('type-id'),
                status: $(this).val()
            },
            success: function(response) {
                toastr[response.success ? 'success' : 'error'](response.message || (response.success ? 'Status updated successfully!' : 'Failed to update status.'));
            },
            error: function() {
                toastr.error('Error updating status.');
            }
        });
    });

    $('.pay_status-type').on('change', function() {
        $.ajax({
            url: '{{ route("admin.booking.status-type") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: $(this).data('type-id'),
                pay_status: $(this).val()
            },
            success: function(response) {
                toastr[response.success ? 'success' : 'error'](response.message || (response.success ? 'Payment status updated successfully!' : 'Failed to update payment status.'));
            },
            error: function() {
                toastr.error('Error updating payment status.');
            }
        });
    });
});
</script>
@endpush

@endpush

