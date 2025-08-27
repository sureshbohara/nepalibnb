<form method="GET" action="{{ route('search') }}">
  <section class="search-section section active" id="searchSection">
    <div class="search-container container">
      <div class="search-bar">

 
        <div class="flex-grow-1">
          <select name="city" class="search-input" aria-label="Select city">
            <option value="" disabled selected>Where to? (e.g., Kathmandu, Bhaktapur)</option>
            @foreach ($municipalities as $key => $city)
              <option value="{{ $key }}" @if(request('city') == $key) selected @endif>{{ $city }}</option>
            @endforeach
          </select>
        </div>

        <div class="search-divider"></div>

   
        <div class="flex-grow-1">
          <select name="listing_type" class="search-input" aria-label="Select listing type">
            <option value="" disabled selected>Listing type</option>
            <option value="Entire Home" @if(request('listing_type') == 'Entire Home') selected @endif>Entire Home</option>
            <option value="Private Room" @if(request('listing_type') == 'Private Room') selected @endif>Private Room</option>
            <option value="Shared Room" @if(request('listing_type') == 'Shared Room') selected @endif>Shared Room</option>
          </select>
        </div>

        <div class="search-divider"></div>

       
        <input type="text" name="check_in" class="search-input" placeholder="Check in" aria-label="Check in date" id="checkIn" value="{{ request('check_in') }}">

        <div class="search-divider"></div>

    
        <input type="text" name="check_out" class="search-input" placeholder="Check out" aria-label="Check out date" id="checkOut" value="{{ request('check_out') }}">

        <div class="search-divider"></div>

     
        <button class="search-btn d-none d-lg-block" type="submit" aria-label="Search">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <button class="search-btn d-lg-none" type="submit" aria-label="Search">
          <i class="fa-solid fa-magnifying-glass"></i> Search
        </button>

      </div>
    </div>
  </section>
</form>
