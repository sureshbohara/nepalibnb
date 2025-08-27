<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="{{ asset('front_assets/js/script.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
 <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>

    @if (session('success'))
        toastr.success('{{ session('success') }}');
    @endif
    @if (session('error'))
        toastr.error('{{ session('error') }}');
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error('{{ $error }}');
        @endforeach
    @endif
</script>

   <script type="text/javascript">
    $('#profileUpdate').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $(document).find("span.text-danger").remove();
        $.ajax({
            type: 'POST',
            url: "{{ route('profile.update') }}",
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
            } else {
                 toastr.error(response.error || 'Failed to update');
            }
        }

       });
    });
</script>




  
<script>
  $(document).ready(function() {
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    $('#changePassword').submit(function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      $(document).find("span.text-danger").remove();
      $.ajax({
        type: 'POST',
        url: "{{ route('profile.change.password') }}",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
          toastr.success(response.message);
        },
        error: function(response) {
          if (response.responseJSON && response.responseJSON.errors) {
            $.each(response.responseJSON.errors, function(field, messages) {
              const input = $('[name="' + field + '"]');
              input.after('<span class="text-danger small">' + messages[0] + '</span>');
            });
          } else {
            toastr.error(response.responseJSON?.error || 'Failed to update password');
          }
        }
      });
    });
  });
</script>



<script type="text/javascript">
  $('#bookingListing').submit(function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    $(document).find("span.text-danger").remove();
    $.ajax({
        type: 'POST',
        url: "{{ route('bookings.store.guest') }}",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            toastr.success(response.message);
            setTimeout(function() {
                window.location.href = "{{ route('guest.dashboard') }}";
            }, 1500);
        },
        error: function(response) {
            if (response.responseJSON && response.responseJSON.errors) {
                $.each(response.responseJSON.errors, function(field_name, error) {
                    $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                });
            } else {
                toastr.error(response.error || 'Failed to update');
            }
        }
    });
});
</script>



<!-- Your Blade HTML content here -->

<script>
document.addEventListener('DOMContentLoaded', function() {
  const favoriteButtons = document.querySelectorAll('.home-favorite');

  favoriteButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();

      @if(!auth()->check())
        alert('Please log in to add favorites.');
        return;
      @endif

      const listingId = this.dataset.listingId;
      const listingTitle = this.dataset.listingTitle;
      const icon = this.querySelector('i');

      fetch(`/favorite/toggle/${listingId}`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          this.setAttribute('aria-pressed', data.favorited ? 'true' : 'false');

          if (data.favorited) {
            icon.classList.remove('text-muted');
            icon.classList.add('text-danger');
            this.setAttribute('aria-label', `Remove ${listingTitle} from favorites`);
          } else {
            icon.classList.remove('text-danger');
            icon.classList.add('text-muted');
            this.setAttribute('aria-label', `Add ${listingTitle} to favorites`);
          }
        } else {
          alert('Error updating favorites.');
        }
      })
      .catch(() => {
        alert('Failed to update favorites.');
      });
    });
  });
});
</script>



<script>
    $('#newsletterForm').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        $(document).find("span.text-danger").remove();

        $.ajax({
            type: 'POST',
            url: "{{ route('newsletter.subscribe') }}",
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                toastr.success(response.message);
                $('#newsletterForm')[0].reset(); // Clear the form
            },
            error: function(response) {
                if (response.responseJSON && response.responseJSON.errors) {
                    $.each(response.responseJSON.errors, function(field_name, error) {
                        $('[name="' + field_name + '"]').after('<span class="text-danger">' + error[0] + '</span>');
                    });
                } else {
                    toastr.error(response.responseJSON?.message || 'Subscription failed. Please try again.');
                }
            }
        });
    });
</script>


<script type="text/javascript">
    $('#submitCustomerReview').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $(document).find("span.text-danger").remove();
        $.ajax({
            type: 'POST',
            url: "{{ route('front.review') }}",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                toastr.success(response.message);
                $('#submitReviewModal').modal('hide');
                $('#submitCustomerReview')[0].reset();
            },
            error: function(response) {
                if (response.responseJSON?.errors) {
                    $.each(response.responseJSON.errors, function(field_name, error) {
                        $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                    });
                } else {
                    toastr.error('Something went wrong.');
                }
            }
        });
    });
</script>

  <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Fancybox initialized");
            Fancybox.bind('[data-fancybox="gallery"]');
        });
    </script>








