@extends('layouts.app')
@section('title', 'Collection')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Listing'" :subTitle="isset($listing) ? 'Update Listing' : 'Create Listing'" :breadcrumbItems="['Dashboard', 'Amenity']" />
    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">{{ isset($listing) ? 'Update Listing' : 'Create Listing' }}</h6>
             <a class="mb-0 btn btn-light" href="{{route('admin.listing.index')}}">
              <i class="bi bi-table"></i> View All Data
           </a>
        </div>
        <div class="card-body w-100 bg-light p-2">
            <div class="row">
                  @include('admin.listings.form')  
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function addRow(tableId, type) {
        const table = document.getElementById(tableId).querySelector('tbody');
        const index = table.rows.length;
        let rowHtml = '';
        if (type === 'house') {
            rowHtml = `<tr>
                <td><input type="text" name="house_rules[]" class="form-control" placeholder="e.g., No pets allowed" required></td>
                <td><button type="button" class="btn btn-danger removeRow" aria-label="Remove Rule">Remove</button></td>
            </tr>`;
        } else if (type === 'accommodate') {
            rowHtml = `<tr>
                <td><input type="text" name="accommodate[${index}][label]" class="form-control" placeholder="e.g., Bathrooms" required></td>
                <td><input type="text" name="accommodate[${index}][value]" class="form-control" placeholder="e.g., 2" required></td>
                <td><button type="button" class="btn btn-danger removeRow" aria-label="Remove Accommodation">Remove</button></td>
            </tr>`;
        }
        table.insertAdjacentHTML('beforeend', rowHtml);
    }

    document.getElementById('addHouseRule').addEventListener('click', function () {
        addRow('houseRulesTable', 'house');
    });

    document.getElementById('addAccommodate').addEventListener('click', function () {
        addRow('accommodateTable', 'accommodate');
    });

    document.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('removeRow')) {
            e.target.closest('tr').remove();
        }
    });

      $('#listingForm').on('submit', function(e) {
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
                        window.location.href = '{{ route("admin.listing.index") }}';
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

<script type="text/javascript">
  $(document).on('click', '.delete-gallery-image', function () {
    if (!confirm('Are you sure you want to delete this image?')) return;
    const imageName = $(this).data('image');
    const pId = $(this).data('listing-id');
    const button = this;
    $.ajax({
      type: 'POST',
      url: '/admin/listing/' + pId + '/delete-gallery',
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