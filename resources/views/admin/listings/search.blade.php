<form method="get" action="{{ route('admin.listing.index') }}" id="filterForm">
    <div class="card-header py-3">
        <div class="row align-items-center m-0">

            <!-- Property Type Filter -->
            <div class="col-md-3 col-12 mb-md-0 mb-3">
                <select class="form-select" name="city" id="cityType">
                    <option value="">Show all</option>
                    <option value="kathmandu" {{ request('city') == 'kathmandu' ? 'selected' : '' }}>Kathmandu</option>
                    <option value="pokhara" {{ request('city') == 'pokhara' ? 'selected' : '' }}>Pokhara</option>
                    <option value="dharan" {{ request('city') == 'dharan' ? 'selected' : '' }}>Dharan</option>
                    <option value="mustang" {{ request('city') == 'mustang' ? 'selected' : '' }}>Mustang</option>
                    <option value="other" {{ request('city') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <!-- Listing Type Filter -->
            <div class="col-md-3 col-12 mb-md-0 mb-3">
                <select class="form-select" name="listing_type" id="listingType">
                    <option value="">Show all</option>
                    <option value="Entire Home" {{ request('listing_type') == 'entire_home' ? 'selected' : '' }}>Entire Home</option>
                    <option value="Private Room" {{ request('listing_type') == 'private_room' ? 'selected' : '' }}>Private Room</option>
                    <option value="Shared Room" {{ request('listing_type') == 'shared_room' ? 'selected' : '' }}>Shared Room</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-md-2 col-6 mb-md-0 mb-3">
                <select class="form-select" name="status" id="statusSelect">
                    <option value="" {{ request('status') === null || request('status') === '' ? 'selected' : '' }}>Show all</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Publish</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <!-- Host Filter -->
            <div class="col-md-2 col-6 mb-md-0 mb-3">
                <select class="form-select" name="user_id" id="hostSelect">
                    <option value="" {{ request('user_id') === null || request('user_id') === '' ? 'selected' : '' }}>Show all</option>
                    @foreach($hosts as $id => $name)
                        <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>


            <!-- Reset Button -->
            <div class="col-md-2 col-6">
                <a href="{{ route('admin.listing.index') }}" class="btn btn-custom w-100">Reset</a>
            </div>

        </div>
    </div>
</form>
