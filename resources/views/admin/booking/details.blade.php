<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            transition: background-color 0.3s, color 0.3s;
        }
        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .list-group-item {
            border: none;
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
            color: #475569;
        }
        .list-group-item strong {
            font-weight: 600;
            color: #1e293b;
        }
        .badge-confirmed {
            background-color: #16a34a;
            color: white;
        }
        .badge-pending {
            background-color: #dc2626;
            color: white;
        }
        .img-thumbnail {
            border-radius: 0.5rem;
            max-width: 100%;
            height: auto;
            cursor: pointer;
        }
        .rounded-circle {
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }
        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 200px;
            height: 100px;
            background-color: #f1f5f9;
            color: #64748b;
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }
        .btn-secondary {
            background: linear-gradient(135deg, #4a5568, #2d3748);
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-copy {
            font-size: 0.875rem;
            padding: 0.25rem 0.5rem;
        }
        .sticky-footer {
            position: sticky;
            bottom: 0;
            background-color: #f8fafc;
            padding: 1rem;
            z-index: 1000;
        }
        @media (max-width: 767.98px) {
            .sticky-footer {
                position: fixed;
                width: 100%;
                bottom: 0;
                left: 0;
            }
        }
        /* Dark Mode */
        body.dark-mode {
            background-color: #1e293b;
            color: #f1f5f9;
        }
        body.dark-mode .card {
            background-color: #2d3748;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        }
        body.dark-mode .list-group-item {
            color: #cbd5e1;
        }
        body.dark-mode .list-group-item strong {
            color: #f1f5f9;
        }
        body.dark-mode .sticky-footer {
            background-color: #1e293b;
        }
        body.dark-mode .image-placeholder {
            background-color: #374151;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <section class="container my-4" aria-labelledby="booking-details">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 id="booking-details" class="fw-semibold">Booking Details</h2>
            <button class="btn btn-outline-secondary btn-sm" onclick="toggleDarkMode()" aria-label="Toggle dark mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <div class="accordion" id="bookingAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#bookingDetailsCollapse" aria-expanded="true" aria-controls="bookingDetailsCollapse">
                                Booking Information
                            </button>
                        </h3>
                        <div id="bookingDetailsCollapse" class="accordion-collapse collapse show" data-bs-parent="#bookingAccordion">
                            <div class="accordion-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="fas fa-id-badge me-2"></i>
                                        <strong>Booking ID:</strong> {{ $booking->id }}
                                        <button class="btn btn-outline-primary btn-copy ms-2" onclick="copyToClipboard('{{ $booking->id }}')" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy Booking ID">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </li>
                                    <li class="list-group-item"><i class="fas fa-calendar-check me-2"></i><strong>Check-in:</strong> {{ $booking->check_in->format('Y-m-d') }}</li>
                                    <li class="list-group-item"><i class="fas fa-calendar-times me-2"></i><strong>Check-out:</strong> {{ $booking->check_out->format('Y-m-d') }}</li>
                                    <li class="list-group-item"><i class="fas fa-dollar-sign me-2"></i><strong>Total Price:</strong> ${{ number_format($booking->total_price, 2) }}</li>
                                    <li class="list-group-item">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Status:</strong> 
                                        <span class="badge {{ $booking->status == 'confirmed' ? 'badge-confirmed' : 'badge-pending' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-credit-card me-2"></i>
                                        <strong>Payment Status:</strong> 
                                        <span class="badge {{ $booking->pay_status == 'paid' ? 'badge-confirmed' : 'badge-pending' }}">
                                            {{ ucfirst($booking->pay_status) }}
                                        </span>
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-receipt me-2"></i>
                                        <strong>Transaction ID:</strong> {{ $booking->transaction_id ?? 'N/A' }}
                                        @if($booking->transaction_id)
                                            <button class="btn btn-outline-primary btn-copy ms-2" onclick="copyToClipboard('{{ $booking->transaction_id }}')" data-bs-toggle="tooltip" data-bs-placement="top" title="Copy Transaction ID">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        @endif
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-image me-2"></i>
                                        <strong>Payment Screenshot:</strong><br>
                                        @if($booking->payment_screenshot)
                                            <img src="{{ $booking->image_url }}" alt="Payment Screenshot" class="img-thumbnail" style="max-width: 200px;" data-bs-toggle="modal" data-bs-target="#screenshotModal" loading="lazy">
                                        @else
                                            <div class="image-placeholder">No Screenshot Uploaded</div>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#guestDetailsCollapse" aria-expanded="false" aria-controls="guestDetailsCollapse">
                                Guest Details
                            </button>
                        </h3>
                        <div id="guestDetailsCollapse" class="accordion-collapse collapse" data-bs-parent="#bookingAccordion">
                            <div class="accordion-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><i class="fas fa-users me-2"></i><strong>Adults:</strong> {{ $booking->adults }}</li>
                                    <li class="list-group-item"><i class="fas fa-child me-2"></i><strong>Children:</strong> {{ $booking->children }}</li>
                                    <li class="list-group-item"><i class="fas fa-baby me-2"></i><strong>Infants:</strong> {{ $booking->infants }}</li>
                                    <li class="list-group-item"><i class="fas fa-paw me-2"></i><strong>Pets:</strong> {{ $booking->pets }}</li>
                                    <li class="list-group-item" data-bs-toggle="tooltip" data-bs-placement="top" title="Any special requests made by the guest">
                                        <i class="fas fa-comment me-2"></i>
                                        <strong>Special Requests:</strong> {{ $booking->special_requests ?: 'None' }}
                                    </li>
                                    <li class="list-group-item"><i class="fas fa-check-circle me-2"></i><strong>Terms Accepted:</strong> {{ $booking->terms_accepted ? 'Yes' : 'No' }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container my-4" aria-labelledby="customer-info">
        <h2 id="customer-info" class="mb-4 fw-semibold">Customer Information</h2>
        <div class="card mb-4">
            <div class="card-body d-flex flex-column flex-md-row gap-3">
                <div class="flex-shrink-0">
                    <img src="{{ $booking->user->image_url }}" alt="Photo of {{ $booking->user->name }}" class="rounded-circle" width="100" height="100" loading="lazy">
                </div>
                <div>
                    <p class="mb-2"><i class="fas fa-user me-2"></i><strong>Name:</strong> {{ $booking->user->name }}</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2"></i><strong>Email:</strong> {{ $booking->user->email }}</p>
                    <p class="mb-2"><i class="fas fa-phone me-2"></i><strong>Phone:</strong> {{ $booking->user->phone_number }}</p>
                    <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i><strong>Address:</strong> 
                        {{ $booking->user->address }}, 
                        {{ $booking->user->city }}, 
                        {{ $booking->user->state }}, 
                        {{ $booking->user->country }}
                    </p>
                    <p class="mb-2"><i class="fas fa-info me-2"></i><strong>Bio:</strong> {{ $booking->user->bio ?? 'N/A' }}</p>
                    <p class="mb-2">
                        <i class="fas fa-user-check me-2"></i>
                        <strong>Status:</strong> 
                        <span class="badge {{ $booking->user->status ? 'badge-confirmed' : 'badge-pending' }}">
                            {{ $booking->user->status ? 'Active' : 'Inactive' }}
                        </span>
                    </p>
                    <p class="mb-2"><i class="fas fa-envelope-open-text me-2"></i><strong>Email Verified:</strong> {{ $booking->user->email_verified_at ? $booking->user->email_verified_at->format('Y-m-d') : 'No' }}</p>
                </div>
            </div>
        </div>
    </section>

    @if($booking->listing)
    <section class="container my-4" aria-labelledby="listing-info">
        <h2 id="listing-info" class="mb-4 fw-semibold">Listing Information</h2>
        <div class="card mb-4">
            <div class="card-body">
                <p class="mb-2"><i class="fas fa-home me-2"></i><strong>Title:</strong> {{ $booking->listing->title }}</p>
                <p class="mb-2"><i class="fas fa-map-pin me-2"></i><strong>Location:</strong> {{ $booking->listing->address ?? 'N/A' }}</p>
            </div>
        </div>
    </section>
    @endif

 
    @if($booking->payment_screenshot)
    <div class="modal fade" id="screenshotModal" tabindex="-1" aria-labelledby="screenshotModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="screenshotModalLabel">Payment Screenshot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ $booking->image_url }}" alt="Payment Screenshot" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="sticky-footer text-end">
        <a href="{{ route('admin.booking.index') }}" class="btn btn-secondary">Back to Bookings</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Copied to clipboard!');
            }).catch(() => {
                alert('Failed to copy.');
            });
        }

        function toggleDarkMode() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
        }

        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }
    </script>
</body>
</html>