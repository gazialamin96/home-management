<div class="ad-topbar">

    <!-- Gradient Background -->
    <div class="ad-topbar__bg"></div>

    <!-- Content Row -->
    <div class="ad-topbar__content">

        <!-- LEFT: Hamburger (Mobile Only) -->
        <div class="ad-topbar__left">
            <button id="poSidebarToggleTop"
                    class="ad-hamburger d-lg-none"
                    type="button"
                    aria-label="Open sidebar">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- CENTER: Breadcrumb + Title -->
        <div class="ad-topbar__center">

            <nav class="ad-breadcrumb">
                <ol>
                    <li><a href="{{ route('property_owner.dashboard') }}">Dashboard</a></li>
                    <li>Overview</li>
                </ol>
            </nav>

            <h2 class="ad-page-title">Dashboard</h2>

        </div>

        <!-- RIGHT (Optional future icons) -->
        <div class="ad-topbar__right d-none d-md-flex">
            <!-- notifications/profile later -->
        </div>

    </div>

</div>