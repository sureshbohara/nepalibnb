@extends('layouts.app')

@section('title', 'Host User')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Host User'" :subTitle="'Host List'" :breadcrumbItems="['Dashboard', 'Host']" />

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h5 class="mb-0">Host User List</h5>

            <a class="mb-0 btn btn-light" href="{{route('admin.host.create')}}">
              <i class="bi bi-pencil-square"></i> Create New Data
           </a>

        </div>

        <div class="card-body w-100 bg-light p-2">
            @include('admin.host.table')
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('input[type="checkbox"]').on('change', function() {
        const $checkbox = $(this);
        const $form = $checkbox.closest('form');
        const statusId = $form.find('input[name="status_id"]').val();
        $checkbox.prop('disabled', true);
        $.ajax({
            url: "{{ route('admin.host.status') }}",
            method: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status_id: statusId,
                status: $checkbox.is(':checked') ? 1 : 0
            },
            success: function(response) {
                $checkbox.prop('disabled', false);
                if (response.status === 200) {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.error || 'Failed to update status');
                }
            },
            error: function(xhr, status, error) {
                $checkbox.prop('disabled', false);
                toastr.error('An error occurred while updating the status');
            }
        });
    });
});
</script>
@endpush