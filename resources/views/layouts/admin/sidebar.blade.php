<aside class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div><img src="{{ $setting->logo ? asset('storage/' . $setting->logo) : asset('default/noimage.png') }}" class="logo-icon" alt="Logo"></div>
        <div>
            <h4 class="logo-text">System Name</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class="bi bi-chevron-double-left"></i>
        </div>
    </div>

    <ul class="metismenu" id="menu">
        @can('read-setting')
            <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <div class="parent-icon"><i class="bi bi-house-door"></i></div>
                    <div class="menu-title">Main Dashboard</div>
                </a>
            </li>
        @endcan

        @canany(['read-category', 'read-amenities', 'read-listing', 'read-review'])
            <li class="{{ request()->routeIs(['admin.category.index', 'admin.amenities.index', 'admin.listing.index', 'admin.review.index']) ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bi bi-grid"></i></div>
                    <div class="menu-title">Manage Collection</div>
                </a>
                <ul>
                    @can('read-amenities')
                        <li class="{{ request()->routeIs('admin.amenities.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.amenities.index') }}">
                                <i class="bi bi-star-fill"></i> Manage Amenities
                            </a>
                        </li>
                    @endcan
                    @can('read-category')
                        <li class="{{ request()->routeIs('admin.category.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.category.index') }}">
                                <i class="bi bi-tags"></i> Manage Category
                            </a>
                        </li>
                    @endcan
                    @can('read-listing')
                        <li class="{{ request()->routeIs('admin.listing.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.listing.index') }}">
                                <i class="bi bi-building"></i> Manage Listing
                            </a>
                        </li>
                    @endcan
                    @can('read-review')
                        <li class="{{ request()->routeIs('admin.review.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.review.index') }}">
                                <i class="bi bi-star-fill"></i> Manage Review
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        @canany(['read-banner', 'read-faqs', 'read-gallery'])
            <li class="{{ request()->routeIs(['admin.banner.index', 'admin.faqs.index', 'admin.gallery.index']) ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bi bi-globe2"></i></div>
                    <div class="menu-title">Manage Website</div>
                </a>
                <ul>
                    @can('read-banner')
                        <li class="{{ request()->routeIs('admin.banner.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.banner.index') }}">
                                <i class="bi bi-image-fill"></i> Manage Banner
                            </a>
                        </li>
                    @endcan
                    @can('read-faqs')
                        <li class="{{ request()->routeIs('admin.faqs.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.faqs.index') }}">
                                <i class="bi bi-question-circle-fill"></i> Manage FAQs
                            </a>
                        </li>
                    @endcan
                    @can('read-gallery')
                        <li class="{{ request()->routeIs('admin.gallery.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.gallery.index') }}">
                                <i class="bi bi-images"></i> Manage Gallery
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        @can('read-setting')
            <li class="{{ request()->segment(3) == 'process' ? 'mm-active' : '' }}">
                <a href="{{ route('admin.settings.show', 'process') }}">
                    <div class="parent-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <div class="menu-title">Work Process</div>
                </a>
            </li>
        @endcan

        @can('read-page')
            <li class="{{ request()->routeIs('admin.page.index') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.page.index') }}">
                    <div class="parent-icon"><i class="bi bi-file-earmark-text"></i></div>
                    <div class="menu-title">Manage Page</div>
                </a>
            </li>
        @endcan

        @canany(['read-user', 'read-permission', 'read-user', 'read-host'])
            <li class="{{ request()->routeIs(['admin.users.index', 'admin.permission.index', 'admin.users.activities', 'admin.host.index']) ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bi bi-people-fill"></i></div>
                    <div class="menu-title">System Users</div>
                </a>
                <ul>
                    @can('read-user')
                        <li class="{{ request()->routeIs(['admin.users.index', 'admin.user.index']) ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.users.index') }}">
                                <i class="bi bi-person-lines-fill"></i> System User
                            </a>
                        </li>
                    @endcan
                    @can('read-host')
                        <li class="{{ request()->routeIs('admin.host.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.host.index') }}">
                                <i class="bi bi-person-badge"></i> Host User
                            </a>
                        </li>
                    @endcan
                    @can('read-permission')
                        <li class="{{ request()->routeIs('admin.permission.index') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.permission.index') }}">
                                <i class="bi bi-shield-lock-fill"></i> Permission Access
                            </a>
                        </li>
                    @endcan
                    @can('read-user')
                        <li class="{{ request()->routeIs('admin.users.activities') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.users.activities') }}">
                                <i class="bi bi-clock-history"></i> User Activities
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcanany

        @can('read-booking')
            <li class="{{ request()->routeIs('admin.booking.index') ? 'mm-active' : '' }}">
    <a href="{{ route('admin.booking.index') }}">
        <div class="parent-icon"><i class="bi bi-calendar-check"></i></div>
        <div class="menu-title">Manage Booking</div>
    </a>
</li>
        @endcan



        @can('read-setting')
            <li class="{{ request()->routeIs('admin.site.health') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.site.health') }}">
                    <div class="parent-icon"><i class="bi bi-heart-pulse-fill"></i></div>
                    <div class="menu-title">Site Health</div>
                </a>
            </li>
        @endcan

        @can('read-setting')
            <li class="{{ request()->routeIs('admin.settings.show') && in_array(request()->segment(3), ['custom-style', 'custom-js', 'custom-html']) ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bi bi-code-slash"></i></div>
                    <div class="menu-title">Custom Code</div>
                </a>
                <ul>
                    <li class="{{ request()->segment(3) == 'custom-style' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'custom-style') }}">
                            <i class="bi bi-filetype-css"></i> Custom CSS
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'custom-js' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'custom-js') }}">
                            <i class="bi bi-filetype-js"></i> Custom JS
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'custom-html' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'custom-html') }}">
                            <i class="bi bi-filetype-html"></i> Custom HTML
                        </a>
                    </li>
                </ul>
            </li>
        @endcan

        @can('read-setting')
            <li class="{{ request()->routeIs('admin.settings.show') && in_array(request()->segment(3), ['general', 'media', 'seo', 'smtp', 'google', 'information', 'activation']) ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bi bi-gear-fill"></i></div>
                    <div class="menu-title">Manage Setting</div>
                </a>
                <ul>
                    <li class="{{ request()->segment(3) == 'general' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'general') }}">
                            <i class="bi bi-gear"></i> General Setting
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'media' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'media') }}">
                            <i class="bi bi-image-fill"></i> Media Setting
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'seo' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'seo') }}">
                            <i class="bi bi-search"></i> SEO Setting
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'smtp' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'smtp') }}">
                            <i class="bi bi-envelope-fill"></i> SMTP Setting
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'google' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'google') }}">
                            <i class="bi bi-google"></i> Google Setting
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'information' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'information') }}">
                            <i class="bi bi-info-circle-fill"></i> Information
                        </a>
                    </li>
                    <li class="{{ request()->segment(3) == 'activation' ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.settings.show', 'activation') }}">
                            <i class="bi bi-toggle-on"></i> Activation Setting
                        </a>
                    </li>
                </ul>
            </li>
        @endcan
    </ul>
</aside>