<header class="top-header">
    <nav class="navbar navbar-expand">
        <div class="mobile-toggle-icon d-xl-none" aria-label="Toggle Menu">
            <i class="bi bi-list"></i>
        </div>

        <div class="top-navbar-right ms-3 ms-auto">
            <ul class="navbar-nav align-items-center">
                <!-- Dark Mode Toggle -->
                <li class="nav-item">
                    <a id="darkModeButton" class="nav-link" href="javascript:void(0);">
                        <div class="user-setting d-flex align-items-center gap-1">
                            <img id="moonIcon" src="{{ asset('default/moon_light.png') }}" class="user-img" alt="Toggle Theme">
                            <div class="user-name d-none d-sm-block">Light</div>
                        </div>
                    </a>
                </li>

                <!-- View Website Link -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}" target="_blank">
                        <div class="user-setting d-flex align-items-center gap-1">
                            <img src="{{ asset('default/website.png') }}" class="user-img" alt="View Website">
                            <div class="user-name d-none d-sm-block">View Website</div>
                        </div>
                    </a>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown dropdown-large">
                    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                        <div class="user-setting d-flex align-items-center gap-1">
                            <img src="{{ Auth::guard('admin')->user()->image_url }}" class="user-img" alt="User Image">
                            <div class="user-name d-none d-sm-block">{{ Auth::guard('admin')->user()->name }}</div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile.update') }}">
                                <div class="d-flex align-items-center">
                                    <img src="{{ Auth::guard('admin')->user()->image_url }}" alt="User Profile" class="rounded-circle" width="60" height="60">
                                    <div class="ms-3">
                                        <h6 class="mb-0 dropdown-user-name">{{ Auth::guard('admin')->user()->name }}</h6>
                                        <small class="mb-0 dropdown-user-designation text-secondary">{{ Auth::guard('admin')->user()->role->name }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile.update') }}">
                                <div class="d-flex align-items-center">
                                    <div class="setting-icon"><i class="bi bi-person-fill"></i></div>
                                    <div class="setting-text ms-3"><span>Update Profile</span></div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.password.update') }}">
                                <div class="d-flex align-items-center">
                                    <div class="setting-icon"><i class="bi bi-lock"></i></div>
                                    <div class="setting-text ms-3"><span>Change Password</span></div>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item" style="color: #4f8f4f;">
                                    <div class="d-flex align-items-center">
                                        <div class="setting-icon"><i class="bi bi-lock-fill"></i></div>
                                        <div class="setting-text ms-3"><span>Logout</span></div>
                                    </div>
                                </button>
                            </form>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form id="delete-account-form" action="{{ route('admin.account.delete') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <a class="dropdown-item" href="#" onclick="confirmDelete(event, 'delete-account-form')">
                                    <div class="d-flex align-items-center">
                                        <div class="setting-icon"><i class="bi bi-trash"></i></div>
                                        <div class="setting-text ms-3"><span>Account Delete</span></div>
                                    </div>
                                </a>
                            </form>
                        </li>
                    </ul>
                </li>

                <!-- Messages Dropdown -->
                <li class="nav-item dropdown dropdown-large">
                    <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                        <div class="messages">
                            <span class="notify-badge">{{ $todayBookings->count() }}</span>
                            <i class="bi bi-chat"></i>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-0">
                        <div class="p-2 border-bottom m-2">
                            <h5 class="h5 mb-0">Today Notifications</h5>
                        </div>
                        <div class="header-message-list p-2">
                            @forelse($todayBookings as $booking)
                                <a class="dropdown-item" href="" style="border: 1px solid; margin-bottom: 3px;">
                                    <div class="d-flex align-items-center">
                                        <div class="ms-3 flex-grow-1">
                                            <h6 class="mb-0 dropdown-msg-user">
                                                <i class="bi bi-building"></i> {{ $booking->listing->title ?? 'Unknown Listing' }}
                                                <span class="float-end"><i class="bi bi-person-circle"></i> {{ $booking->user->name ?? 'Guest' }}</span>
                                            </h6>
                                            <small class="mb-0 dropdown-msg-text text-secondary d-flex align-items-center">
                                                Status: {{ ucfirst($booking->status) }}<br>
                                                Time: {{ $booking->created_at->format('H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="dropdown-item text-center text-muted">
                                    No bookings for today
                                </div>
                            @endforelse
                        </div>
                        <div class="p-2">
                            <hr class="dropdown-divider">
                            <a class="dropdown-item" href="">
                                <div class="text-center">View All Bookings</div>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>

