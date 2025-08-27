<form action="{{ route('booking.process') }}" method="GET" class="booking-form row">

  <input type="hidden" name="listing_id" value="{{ $listing->id }}">
  <input type="hidden" name="price" value="{{ $listing->new_price }}">

  <h4 class="booking-title">Add dates for prices</h4>

     <div class="form-group col-12 col-md-6 mb-3">
        <label for="checkIn" class="form-label">CHECK-IN</label>
        <input type="date" name="check_in" class="form-control"  value="{{ request('check_in') }}" autocomplete="off">
    </div>

    <div class="form-group col-12 col-md-6 mb-3">
        <label for="checkOut" class="form-label">CHECKOUT</label>
        <input type="date" name="check_out" class="form-control"  value="{{ request('check_out') }}" autocomplete="off">
    </div>


  <div class="col-md-6 col-12 mb-3">
    <h5 class="guest-category">Adults <span class="guest-age">Age 13+</span></h5>
    <select class="form-control" name="adults" id="adults">
      @for ($i = 1; $i <= 11; $i++)
        <option value="{{ $i }}" {{ request('adults') == $i ? 'selected' : '' }}>{{ $i }} adult{{ $i > 1 ? 's' : '' }}</option>
      @endfor
    </select>
  </div>

  <div class="col-md-6 col-12 mb-3">
    <h5 class="guest-category">Children <span class="guest-age">Ages 2–12</span></h5>
    <select class="form-control" name="children" id="children">
      @for ($i = 0; $i <= 4; $i++)
        <option value="{{ $i }}" {{ request('children') == $i ? 'selected' : '' }}>{{ $i }} child{{ $i !== 1 ? 'ren' : '' }}</option>
      @endfor
    </select>
  </div>

  <div class="col-md-6 col-12 mb-3">
    <h5 class="guest-category">Infants <span class="guest-age">Under 2</span></h5>
    <select class="form-control" name="infants" id="infants">
      @for ($i = 0; $i <= 2; $i++)
        <option value="{{ $i }}" {{ request('infants') == $i ? 'selected' : '' }}>{{ $i }} infant{{ $i !== 1 ? 's' : '' }}</option>
      @endfor
    </select>
  </div>

  <div class="col-md-6 col-12 mb-3">
    <h5 class="guest-category">Pets</h5>
    <select class="form-control" name="pets" id="pets">
      @for ($i = 0; $i <= 3; $i++)
        <option value="{{ $i }}" {{ request('pets') == $i ? 'selected' : '' }}>{{ $i }} pet{{ $i !== 1 ? 's' : '' }}</option>
      @endfor
    </select>
  </div>



 <div class="col-md-12 col-12 mb-3 d-flex">

    <button type="submit" class="btn btn-host me-2">
      Book Now
    </button>

    <a href="#checkAvailability" class="btn app-btn me-2 hidden-xs">
      Availability
    </a>

     @if($listing->pricingRules->count())
    <a href="#" id="btnCheckOfferPrice" class="btn app-btn hidden-xs">
      Check Offer Price
    </a>
      @endif
  </div>


</form>

@if($listing->pricingRules->count())
<div id="checkOfferPrice" style="display: none; margin-top: 20px;">
  
        <h4>Pricing Rules</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Price per Night</th>
                </tr>
            </thead>
            <tbody>
                @foreach($listing->pricingRules as $rule)
                    <tr>
                        <td>{{ $rule->start_date ? \Carbon\Carbon::parse($rule->start_date)->format('M d, Y') : 'N/A' }}</td>
                        <td>{{ $rule->end_date ? \Carbon\Carbon::parse($rule->end_date)->format('M d, Y') : 'N/A' }}</td>
                        <td>Rs {{ number_format($rule->price_per_night, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
</div>
@endif
<style>
  .booking-form {
    padding: 10px;
    margin: 0 auto;
  }

  .booking-title {
    margin-bottom: 20px;
    font-size: 18px;
    color: #333;
    font-weight: 600;
    width: 100%;
  }

  .form-group {
    margin-bottom: 20px;
  }

  .form-control {
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 10px;
    width: 100%;
    background: #fff;
    cursor: pointer;
    transition: border-color 0.3s;
  }

  .form-control:focus {
    border-color: #ff2e63;
    outline: none;
    box-shadow: 0 0 5px rgba(255, 46, 99, 0.3);
  }

  .form-label {
    display: block;
    font-size: 12px;
    color: #666;
    margin-bottom: 5px;
  }

  .guest-category {
    margin-bottom: 5px;
    font-size: 14px;
    color: #333;
    font-weight: 500;
  }

  .guest-age {
    font-size: 12px;
    color: #666;
  }

 

  @media (max-width: 768px) {
    .booking-form {
      padding: 0px;
    }
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const btnOfferPrice = document.getElementById('btnCheckOfferPrice');
    const offerPriceSection = document.getElementById('checkOfferPrice');
    btnOfferPrice.addEventListener('click', function(e) {
        e.preventDefault()
        if (offerPriceSection.style.display === 'none' || offerPriceSection.style.display === '') {
            offerPriceSection.style.display = 'block';
        } else {
            offerPriceSection.style.display = 'none';
        }

        offerPriceSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});

</script>