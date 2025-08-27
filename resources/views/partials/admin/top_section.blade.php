<div class="row row-cols-1 row-cols-md-2 row-cols-lg-2 row-cols-xl-4">
    <!-- Total Host -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Hosts</p>
                        <h4 class="my-1">{{ $totalHost }}</h4>
                        <p class="mb-0 font-13 {{ $totalHostLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-person-circle"></i> {{ abs($totalHost - $totalHostLastWeek) }} {{ $totalHost >= $totalHostLastWeek ? 'more' : 'less' }} than last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-purple text-white ms-auto">
                        <i class="bi bi-person-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Customer -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Customers</p>
                        <h4 class="my-1">{{ $totalCustomer }}</h4>
                        <p class="mb-0 font-13 {{ $totalCustomerLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-people-fill"></i> {{ abs($totalCustomer - $totalCustomerLastWeek) }} {{ $totalCustomer >= $totalCustomerLastWeek ? 'more' : 'less' }} than last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-success text-white ms-auto">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Category -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Categories</p>
                        <h4 class="my-1">{{ $totalCategory }}</h4>
                        <p class="mb-0 font-13 {{ $totalCategoryLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-tags-fill"></i> {{ abs($totalCategory - $totalCategoryLastWeek) }} {{ $totalCategory >= $totalCategoryLastWeek ? 'more' : 'less' }} than last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-danger text-white ms-auto">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Listing -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Listings</p>
                        <h4 class="my-1">{{ $totalListing }}</h4>
                        <p class="mb-0 font-13 {{ $totalListingLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-list-ul"></i> {{ abs($totalListing - $totalListingLastWeek) }} {{ $totalListing >= $totalListingLastWeek ? 'more' : 'less' }} than last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-info text-white ms-auto">
                        <i class="bi bi-list-ul"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>