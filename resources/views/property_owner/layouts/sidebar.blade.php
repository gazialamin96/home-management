{{-- resources/views/property_owner/layouts/sidebar.blade.php --}}
@php
    $isDashboard   = Request::routeIs('property_owner.dashboard');
    $isPropertyAll = Request::routeIs('property_owner.property.*');
    $isPropertyAdd = Request::routeIs('property_owner.property.create');
    $isPropertyLst = Request::routeIs('property_owner.property.index');
    $isBookings    = Request::routeIs('property_owner.booking.index');
    $isTenants     = Request::routeIs('property_owner.tenant.index');
    $isPayments    = Request::routeIs('property_owner.payment.index');
    $isMaintenance = Request::routeIs('property_owner.maintenance.index');
    $isMessages    = Request::routeIs('property_owner.message.index');
    $isReports     = Request::routeIs('property_owner.report.index');
    $isProfile     = Request::routeIs('property_owner.profile.index');
@endphp

<aside id="poSidebar" class="ad-sidebar" aria-label="Main navigation">
    <div class="ad-sidebar__header">
        <a href="{{ route('property_owner.dashboard') }}" class="ad-brand" aria-label="Go to Dashboard">
            <span class="ad-brand__logo">
                <i class="fas fa-th-large" aria-hidden="true"></i>
            </span>
            <span class="ad-brand__text">Owner Panel</span>
        </a>

        <!-- Hamburger (desktop collapse / mobile open) -->
        <button id="poSidebarToggle"
                class="ad-sidebar__toggle"
                type="button"
                aria-label="Toggle sidebar"
                aria-controls="poSidebar"
                aria-expanded="true">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="ad-nav" aria-label="Primary">
        <ul class="ad-menu" role="menu">
            <!-- Dashboard -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isDashboard ? 'is-active' : '' }}"
                   href="{{ route('property_owner.dashboard') }}"
                   title="Dashboard"
                   data-tooltip="Dashboard">
                    <i class="fas fa-tachometer-alt ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Dashboard</span>
                </a>
            </li>

            <!-- My Properties (submenu) -->
            <li class="ad-menu__item has-submenu {{ $isPropertyAll ? 'is-open' : '' }}" role="none">
                <button type="button"
                        class="ad-menu__link ad-submenu__toggle"
                        aria-haspopup="true"
                        aria-expanded="{{ $isPropertyAll ? 'true' : 'false' }}"
                        aria-controls="adSubmenuProperties"
                        title="My Properties"
                        data-tooltip="My Properties">
                    <i class="fas fa-home ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">My Properties</span>
                    <i class="fas fa-chevron-down ad-submenu__chevron" aria-hidden="true"></i>
                </button>

                <ul id="adSubmenuProperties" class="ad-submenu" role="menu" aria-label="My Properties">
                    <li class="ad-submenu__item" role="none">
                        <a role="menuitem"
                           class="ad-submenu__link {{ $isPropertyAdd ? 'is-active' : '' }}"
                           href="{{ route('property_owner.property.create') }}"
                           title="Add Property">
                            <i class="fas fa-plus-circle ad-menu__icon" aria-hidden="true"></i>
                            <span class="ad-menu__text">Add Property</span>
                        </a>
                    </li>
                    <li class="ad-submenu__item" role="none">
                        <a role="menuitem"
                           class="ad-submenu__link {{ $isPropertyLst ? 'is-active' : '' }}"
                           href="{{ route('property_owner.property.index') }}"
                           title="Property List">
                            <i class="fas fa-list ad-menu__icon" aria-hidden="true"></i>
                            <span class="ad-menu__text">Property List</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Bookings -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isBookings ? 'is-active' : '' }}"
                   href="{{ route('property_owner.booking.index') }}"
                   title="Bookings"
                   data-tooltip="Bookings">
                    <i class="fas fa-calendar-check ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Bookings</span>
                </a>
            </li>

            <!-- Tenants -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isTenants ? 'is-active' : '' }}"
                   href="{{ route('property_owner.tenant.index') }}"
                   title="Tenants"
                   data-tooltip="Tenants">
                    <i class="fas fa-users ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Tenants</span>
                </a>
            </li>

            <!-- Payments -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isPayments ? 'is-active' : '' }}"
                   href="{{ route('property_owner.payment.index') }}"
                   title="Payments"
                   data-tooltip="Payments">
                    <i class="fas fa-credit-card ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Payments</span>
                </a>
            </li>

            <!-- Maintenance -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isMaintenance ? 'is-active' : '' }}"
                   href="{{ route('property_owner.maintenance.index') }}"
                   title="Maintenance Requests"
                   data-tooltip="Maintenance">
                    <i class="fas fa-tools ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Maintenance Requests</span>
                </a>
            </li>

            <!-- Messages -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isMessages ? 'is-active' : '' }}"
                   href="{{ route('property_owner.message.index') }}"
                   title="Messages"
                   data-tooltip="Messages">
                    <i class="fas fa-envelope ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Messages</span>
                </a>
            </li>

            <!-- Reports -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isReports ? 'is-active' : '' }}"
                   href="{{ route('property_owner.report.index') }}"
                   title="Reports"
                   data-tooltip="Reports">
                    <i class="fas fa-chart-line ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Reports</span>
                </a>
            </li>

            <!-- Divider -->
            <li class="ad-menu__label">ACCOUNT PAGES</li>

            <!-- Profile Settings -->
            <li class="ad-menu__item" role="none">
                <a role="menuitem"
                   class="ad-menu__link {{ $isProfile ? 'is-active' : '' }}"
                   href="{{ route('property_owner.profile.index') }}"
                   title="Profile Settings"
                   data-tooltip="Profile Settings">
                    <i class="fas fa-user-cog ad-menu__icon" aria-hidden="true"></i>
                    <span class="ad-menu__text">Profile Settings</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="ad-menu__item" role="none">
                <form method="POST" action="{{ route('logout') }}" class="ad-logout-form">
                    @csrf
                    <button type="submit"
                            class="ad-menu__link ad-menu__link--button"
                            role="menuitem"
                            title="Logout"
                            data-tooltip="Logout"
                            aria-label="Logout">
                        <i class="fas fa-sign-out-alt ad-menu__icon" aria-hidden="true"></i>
                        <span class="ad-menu__text">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>

<!-- Mobile overlay -->
<div id="poOverlay" class="ad-overlay" aria-hidden="true" hidden></div>
