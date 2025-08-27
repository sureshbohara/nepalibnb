<div class="card h-100 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0" style="color: var(--nepalibnb-secondary); font-weight: 600;">Guest Reviews</h4>
        @auth
            <button type="button" class="btn app-btn" data-bs-toggle="modal" data-bs-target="#submitReviewModal">
                Submit Review
            </button>
        @else
            <a href="{{ route('front.login') }}" class="btn app-btn">Login to Submit Review</a>
        @endauth
    </div>

    @php
        function initials($name) {
            $parts = explode(' ', $name);
            return collect($parts)->map(fn($p) => strtoupper(substr($p, 0, 1)))->implode('');
        }
    @endphp

    @forelse ($reviews->chunk(3) as $reviewChunk)
        <div class="row">
            @foreach ($reviewChunk as $review)
                <div class="col-md-4 mb-4 d-flex">
                    <div class="card w-100 p-3 shadow-sm">
                        <div class="d-flex align-items-center mb-2">
                            <div class="avatar-circle me-3 flex-shrink-0">
                                {{ initials($review->name) }}
                            </div>
                            <div>
                                <h5 class="mb-0">{{ $review->name }}</h5>
                                <small class="text-muted">{{ $review->address }}</small>
                            </div>
                        </div>

                        <div class="mb-2">
                            @for ($i = 0; $i < 5; $i++)
                                <i class="fa {{ $i < $review->rating ? 'fa-star' : 'fa-star-o' }}" style="color: {{ $i < $review->rating ? '#ffc107' : '#ddd' }};"></i>
                            @endfor
                        </div>

                        <p class="mb-0" style="font-style: italic; color: #666;">
                            “{{ $review->review }}”
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @empty
        <p class="text-muted">No reviews yet.</p>
    @endforelse
</div>



<!-- Submit Review Modal -->
<div class="modal fade" id="submitReviewModal" tabindex="-1" aria-labelledby="submitReviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            @php
                $user = auth()->user();
            @endphp

            <form id="submitCustomerReview" method="POST" enctype="multipart/form-data">
                @csrf
                 <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                <input type="hidden" name="user_id" value="{{ $user?->id }}">
                <input type="hidden" name="name" value="{{ $user?->name }}">
                <input type="hidden" name="email" value="{{ $user?->email }}">
                <input type="hidden" name="address" value="{{ $user?->address ?? 'N/A' }}">
                <input type="hidden" name="display_on" value="Review">
                <input type="hidden" name="order_level" value="0">
                <input type="hidden" name="status" value="0">

                <div class="modal-header">
                    <h5 class="modal-title" id="submitReviewModalLabel">Submit a Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rating">Rating</label>
                        <select name="rating" id="rating" class="form-select" required>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="review">Your Review</label>
                        <textarea name="review" id="review" class="form-control" rows="4" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-host">Submit Review</button>
                    <button type="button" class="btn app-btn" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
