<div class="bg-white p-4 rounded shadow-sm border text-center">
    <!-- Profile Image -->
    <img 
        src="{{ Auth::user()->image_url }}"
        sizes="(max-width: 600px) 480px, 800px"
        class="rounded-circle mb-3" 
        width="120" 
        height="120" 
        alt="Profile picture of {{ Auth::user()->name ?? 'Host User' }}" 
        loading="lazy"
    >

    <!-- Name & Email -->
    <h5 class="fw-bold mb-1">{{ Auth::user()->name ?? 'Host User' }}</h5>
    <p class="text-muted small mb-3">{{ Auth::user()->email ?? 'host@example.com' }}</p>
    
    <hr>

    <!-- Dashboard Navigation Tabs -->
    <ul class="nav nav-pills flex-column text-start" id="dashboard-tabs" role="tablist" aria-label="Dashboard Tabs">

        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link active" 
                id="profile-tab" 
                data-bs-toggle="tab" 
                href="#profile" 
                role="tab" 
                aria-controls="profile" 
                aria-selected="true"
            >
                <i class="fas fa-user me-2" aria-hidden="true"></i> Profile
            </a>
        </li>

        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link" 
                id="bookings-tab" 
                data-bs-toggle="tab" 
                href="#bookings" 
                role="tab" 
                aria-controls="bookings" 
                aria-selected="false"
            >
                <i class="fas fa-calendar-check me-2" aria-hidden="true"></i> Bookings
            </a>
        </li>

        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link" 
                id="favorites-tab" 
                data-bs-toggle="tab" 
                href="#favorites" 
                role="tab" 
                aria-controls="favorites" 
                aria-selected="false"
            >
                <i class="fas fa-heart me-2" aria-hidden="true"></i> Favorites
            </a>
        </li>

        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link" 
                id="listings-tab" 
                data-bs-toggle="tab" 
                href="#listings" 
                role="tab" 
                aria-controls="listings" 
                aria-selected="false"
            >
                <i class="fas fa-home me-2" aria-hidden="true"></i> Nepali BNB Listings
            </a>
        </li>


        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link" 
                id="review-tab" 
                data-bs-toggle="tab" 
                href="#review" 
                role="tab" 
                aria-controls="review" 
                aria-selected="false"
            >
                <i class="fas fa-comment-alt me-2" aria-hidden="true"></i> Review
            </a>
        </li>


        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link" 
                id="change-password-tab" 
                data-bs-toggle="tab" 
                href="#change_password" 
                role="tab" 
                aria-controls="change_password" 
                aria-selected="false"
            >
                <i class="fas fa-key me-2" aria-hidden="true"></i> Change Password
            </a>
        </li>


        <li class="nav-item mb-2" role="presentation">
            <a 
                class="nav-link" 
                id="chat-tab" 
                data-bs-toggle="tab" 
                href="#chat" 
                role="tab" 
                aria-controls="chat" 
                aria-selected="false"
            >
                <i class="fas fa-comments me-2" aria-hidden="true"></i> Chat
            </a>
        </li>


        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button 
                    class="nav-link text-danger w-100 text-start border-0 bg-transparent" 
                    aria-label="Log out of your account"
                >
                    <i class="fas fa-sign-out me-2" aria-hidden="true"></i> Logout
                </button>
            </form>
        </li>

    </ul>
</div>
