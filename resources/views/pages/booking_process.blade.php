@extends('layouts.main')
@section('content')
<section class="booking-section py-5 bg-light">
  <div class="container">
    <div class="row g-5">
      <!-- Booking Form -->
      <div class="col-lg-6 col-12">
        <div class="card shadow-sm p-5 h-100 border-0">
          <h3 class="mb-4 fw-bold text-dark">Complete Your Booking</h3>

          @if (auth()->check())
            @if(auth()->user()->role === 'guest')
              <p class="text-muted">Review your details and add any special requests. Click "Continue to Booking" to proceed to payment.</p>
            @elseif(auth()->user()->role === 'host')
              <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-info-circle-fill me-2 fs-4"></i>
                <div>This page is for guests to book listings. As a host, you can <a href="{{ route('host.dashboard') }}" class="text-primary fw-semibold">manage your listings</a>.</div>
              </div>
            @endif
          @else
            <div class="alert alert-warning d-flex align-items-center" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
              <div>Please <a href="{{ route('front.login') }}" class="text-primary fw-semibold">log in</a> to proceed with booking.</div>
            </div>
          @endif

          @php
            use Carbon\Carbon;
            $checkIn = isset($data['check_in']) ? Carbon::parse($data['check_in']) : null;
            $checkOut = isset($data['check_out']) ? Carbon::parse($data['check_out']) : null;
            $nights = $checkIn && $checkOut ? $checkIn->diffInDays($checkOut) : 0;
            $pricePerNight = $listing->new_price ?? 0;
            $totalPrice = $nights * $pricePerNight;
          @endphp

          <form  id="bookingListing" method="POST" class="row g-3">@csrf
            <!-- Hidden Inputs -->
            <input type="hidden" name="listing_id" value="{{ $data['listing_id'] ?? '' }}">
            <input type="hidden" name="check_in" value="{{ request('check_in') }}">
            <input type="hidden" name="check_out" value="{{ request('check_out') }}">
            <input type="hidden" name="adults" value="{{ request('adults') }}">
            <input type="hidden" name="children" value="{{ request('children') }}">
            <input type="hidden" name="infants" value="{{ request('infants') }}">
            <input type="hidden" name="pets" value="{{ request('pets') }}">
            <input type="hidden" name="total_price" value="{{ $totalPrice }}">

            <div class="col-12">
              <label class="form-label fw-semibold">Total Price</label>
              <div class="border rounded p-3 bg-white shadow-sm">
                <p class="mb-1"><strong>Total Nights:</strong> {{ $nights }}</p>
                <p class="mb-1"><strong>Price per Night:</strong> NPR. {{ number_format($pricePerNight, 2) }}</p>
                <hr>
                <p class="fw-bold fs-5 text-success mb-0">NPR. {{ number_format($totalPrice, 2) }}</p>
              </div>
            </div>



            <!-- Payment Screenshot Upload -->
            <div class="col-12">
              <label for="payment_screenshot" class="form-label fw-semibold">Upload eSewa Payment Screenshot</label>
              <input 
                type="file" 
                id="payment_screenshot" 
                name="payment_screenshot" 
                class="form-control" 
                accept="image/png,image/jpeg,image/jpg" 
                {{ auth()->check() && auth()->user()->role === 'guest' ? '' : 'disabled' }}
                required
              >
              @error('payment_screenshot')
                <small class="text-danger">{{ $message }}</small>
              @enderror
              <small class="text-muted">Upload a PNG or JPEG screenshot of the eSewa payment confirmation.</small>
            </div>


            <div class="col-12">
              <label for="phone_number" class="form-label fw-semibold">Phone Number</label>
              <input 
                type="text" 
                id="phone_number" 
                name="phone_number" 
                class="form-control" 
                placeholder="Enter your phone number" 
                value="{{ old('phone_number') }}"
                {{ auth()->check() && auth()->user()->role === 'guest' ? '' : 'disabled' }}
                required
              >
              @error('phone_number')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>



            <div class="col-12">
              <label for="phone_number" class="form-label fw-semibold">Message</label>
              <textarea 
                class="form-control" 
                id="special_requests" 
                name="special_requests" 
                rows="4" 
                placeholder="E.g., Late check-in, extra towels" 
                {{ auth()->check() && auth()->user()->role === 'guest' ? '' : 'disabled' }}
              ></textarea>
              @error('special_requests')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <div class="col-12">
              <div class="form-check">
                <input 
                  type="checkbox" 
                  class="form-check-input" 
                  id="terms_accepted" 
                  name="terms_accepted" 
                  value="1" 
                  required 
                  {{ auth()->check() && auth()->user()->role === 'guest' ? '' : 'disabled' }}
                >
                <label class="form-check-label" for="terms_accepted">
                  I agree to the <a href="{{ route('front.cms', 'terms-conditions') }}" target="_blank" class="text-primary">Terms and Conditions</a>
                </label>
                @error('terms_accepted')
                  <small class="text-danger">{{ $message }}</small>
                @enderror
              </div>
            </div>

            <div class="col-12">
              <button 
                type="submit" 
                class="btn-lg w-100 btn-host" 
                {{ auth()->check() && auth()->user()->role === 'guest' ? '' : 'disabled' }}
                id="submit-btn"
              >
                <span class="btn-text">Continue to Booking</span>
                <span class="btn-loading d-none">Processing...</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Booking Summary -->
      <div class="col-lg-6 col-12">
        <div class="card shadow-sm p-4 h-100 border-0">
          <h3 class="mb-4 text-success fw-bold">Scan The QR Code to Pay with eSewa</h3>
          @if ($listing)
            <div class="mb-4">
              <img 
                src="{{ $setting->image1 ? asset('storage/' . $setting->image1) : asset('default/noimage.png') }}" 
                alt="{{ $listing->title }}" 
                class="img-fluid rounded shadow-sm mb-3" 
                style="max-height: 250px; object-fit: cover;"
              >
              <h5 class="fw-bold">{{ $listing->title }}</h5>
              <p class="text-muted mb-2">
                Price Per Night: <span class="text-dark fw-semibold">NPR. {{ number_format($listing->new_price ?? 0, 2) }}</span>
              </p>
            </div>
          @else
            <p class="text-muted">No listing selected.</p>
          @endif

          <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="bi bi-calendar-check me-2"></i>Check-in</span> 
              <span>{{ $data['check_in'] ?? '-' }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="bi bi-calendar-x me-2"></i>Check-out</span> 
              <span>{{ $data['check_out'] ?? '-' }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="bi bi-people me-2"></i>Adults</span> 
              <span>{{ $data['adults'] ?? '0' }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="bi bi-people me-2"></i>Children</span> 
              <span>{{ $data['children'] ?? '0' }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="bi bi-baby me-2"></i>Infants</span> 
              <span>{{ $data['infants'] ?? '0' }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="bi bi-paw me-2"></i>Pets</span> 
              <span>{{ $data['pets'] ?? '0' }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  // Disable submit if terms not accepted
  document.querySelector('form').addEventListener('submit', function (e) {
    const termsCheckbox = document.querySelector('#terms_accepted');
    if (!termsCheckbox.checked) {
      e.preventDefault();
      alert('Please accept the Terms and Conditions to proceed.');
    }
  });
</script>
@endsection
