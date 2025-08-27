@extends('layouts.app')

@section('title', 'Manage Pricing Rule')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Manage Pricing Rule'" :subTitle="$listing->title" :breadcrumbItems="['Dashboard', 'Properties']" />
    
    <div class="card mb-1">

        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6>Property: {{ $listing->title }}</h6>
            <a class="btn btn-light" href="{{ route('admin.listing.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>

        <div class="card-body bg-light p-2">
            <form id="pricingRulesForm" method="POST" action="{{ route('admin.listing.pricing-rules', $listing->id) }}">
                @csrf

                <div id="pricingRulesWrapper">
                    @foreach($pricingRules as $index => $rule)
                        <div class="row pricing-rule-entry mb-2">
                            <div class="col-md-3">
                                <input type="date" name="pricing_rules[{{ $index }}][start_date]" class="form-control" value="{{ $rule->start_date }}">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="pricing_rules[{{ $index }}][end_date]" class="form-control" value="{{ $rule->end_date }}">
                            </div>
                            <div class="col-md-4">
                                <input type="number" step="0.01" name="pricing_rules[{{ $index }}][price_per_night]" class="form-control" placeholder="Price per night" value="{{ $rule->price_per_night }}" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-entry">×</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary mb-3" id="addPricingRule">+ Add Rule</button>

                <div>
                    <button type="submit" class="btn btn-primary">Save Pricing Rules</button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let counter = {{ $pricingRules->count() }};

    const wrapper = document.getElementById('pricingRulesWrapper');
    const addBtn = document.getElementById('addPricingRule');

    addBtn.addEventListener('click', () => {
        const entry = `
            <div class="row pricing-rule-entry mb-2">
                <div class="col-md-3">
                    <input type="date" name="pricing_rules[${counter}][start_date]" class="form-control">
                </div>
                <div class="col-md-3">
                    <input type="date" name="pricing_rules[${counter}][end_date]" class="form-control">
                </div>
                <div class="col-md-4">
                    <input type="number" step="0.01" name="pricing_rules[${counter}][price_per_night]" class="form-control" placeholder="Price per night" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-entry">×</button>
                </div>
            </div>`;
        wrapper.insertAdjacentHTML('beforeend', entry);
        counter++;
    });

    wrapper.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-entry')) {
            e.target.closest('.pricing-rule-entry').remove();
        }
    });

    $('#pricingRulesForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let url = $(this).attr('action');

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                toastr.success(response.message || 'Pricing rules saved.');
            },
            error: function(response) {
                if (response.responseJSON?.errors) {
                    $.each(response.responseJSON.errors, function (field, message) {
                        toastr.error(message[0] || 'Invalid input');
                    });
                } else {
                    toastr.error(response.responseJSON?.message || 'Failed to process request.');
                }
            }
        });
    });
});
</script>
@endpush
