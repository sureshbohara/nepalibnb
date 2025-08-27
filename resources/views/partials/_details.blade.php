<!-- resources/views/partials/_details.blade.php -->
<h1 class="title mb-2" style="font-size: 18px; font-weight: 500; color: var(--nepalibnb-secondary); text-align: left;">
    {{ $listing->title }}
    @if($listing->instant_bookable)
        | @include('components.badge', ['type' => 'success', 'text' => 'Instant Bookable'])
    @endif
</h1>

<p>
    <span style="color: var(--nepalibnb-secondary); font-weight: 600;">Pricing</span> :
    <span class="text-success fw-bold ms-2">NPR.{{ $listing->new_price }} / per night</span>
</p>

@if($listing->cleaning_fee)
    <p class="mb-1"><strong style="color: var(--nepalibnb-secondary); font-weight: 600;">Cleaning Fee:</strong> NPR.{{ $listing->cleaning_fee }}</p>
@endif

@if($listing->service_fee)
    <p class="mb-1"><strong style="color: var(--nepalibnb-secondary); font-weight: 600;">Service Fee:</strong>NPR.{{ $listing->service_fee }}</p>
@endif

<p class="mb-1"><strong style="color: var(--nepalibnb-secondary); font-weight: 600;">Cancellation Policy:</strong> {{ ucfirst($listing->cancellation_policy) }}</p>

@php
    $accommodateInfo = old('accommodate', $listing->accommodate ?? []);
    if (is_string($accommodateInfo)) $accommodateInfo = json_decode($accommodateInfo, true) ?? [];
@endphp

<p class="mb-2 text-uppercase" style="font-size: 1rem; font-weight: 600; color: var(--nepalibnb-primary);">
    @foreach($accommodateInfo as $index => $config)
        {{ $config['label'] ?? '' }} : {{ $config['value'] ?? '' }} |
    @endforeach
</p>

<div class="mb-2" style="color: var(--nepalibnb-text-gray); font-size: 0.95rem; line-height: 1.6;">
    <dl class="row mb-0">
        <dt class="col-4 fw-bold"><i class="fa fa-check-square text-danger me-2"></i> Address:</dt>
        <dd class="col-8">{{ $listing->address }}</dd>
        <dt class="col-4 fw-bold"><i class="fa fa-check-square text-danger me-2"></i> City:</dt>
        <dd class="col-8">{{ $listing->city }}</dd>
        <dt class="col-4 fw-bold"><i class="fa fa-check-square text-danger me-2"></i> Province:</dt>
        <dd class="col-8">{{ $listing->province }}</dd>
        <dt class="col-4 fw-bold"><i class="fa fa-check-square text-danger me-2"></i> Room Type:</dt>
        <dd class="col-8">{{ $listing->listing_type }}</dd>
    </dl>
</div>

<p class="mb-2" style="color: var(--nepalibnb-text-gray); font-size: 1rem; line-height: 1.8;">
    {!! $listing->description !!}
</p>

@php
    $houseRules = old('house_rules', $listing->house_rules ?? []);
    if (is_string($houseRules)) {
        $houseRules = json_decode($houseRules, true) ?? [];
    }
@endphp

@if(!empty($houseRules))
    <div>
        <p class="text-uppercase" style="font-size: 1rem; font-weight: 600; color: var(--nepalibnb-primary);">
            House Rules
        </p>
        <ul class="list-unstyled" style="color: var(--nepalibnb-text-gray); font-size: 0.95rem;">
            @foreach($houseRules as $rule)
                <li><i class="fa fa-check-square text-danger me-2"></i> {{ $rule }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($listing->amenities && $listing->amenities->count())
    <h2 class="title mb-2" style="font-size: 1.5rem; font-weight: 600; color: var(--nepalibnb-secondary); text-align: left;">What This Place Offers</h2>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($listing->amenities as $amenity)
            <div class="col">
                <div class="card offer-card border-0 p-3 text-center" style="box-shadow: var(--nepalibnb-shadow); transition: var(--nepalibnb-transition); background-color: var(--nepalibnb-white);">
                    <img src="{{ $amenity['image_url'] }}" alt="{{ $amenity['name'] }}"
                         class="mx-auto mb-2" style="width: 48px; height: 48px; object-fit: contain; padding: 10px; background-color: var(--nepalibnb-light-gray); border-radius: 50%;" loading="lazy">
                    <span class="text-uppercase" style="color: var(--nepalibnb-text-gray); font-size: 12px; font-weight: 500;">{{ $amenity->name }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endif