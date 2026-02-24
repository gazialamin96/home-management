{{-- resources/views/property_owner/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Owner Panel')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- Font Awesome v5 (matches your `fas`/`far` classes) --}}
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">

  {{-- PUBLIC asset path (moved from resources/ to public/) --}}
  <link rel="stylesheet" href="{{ asset('property_owner/assets/css/ui1.css') }}">
</head>

<body class="po-has-sidebar">
  @include('property_owner.layouts.sidebar')

  <main>
    @include('property_owner.layouts.topbar')
    <div class="ad-page">
      @yield('content')
    </div>
  </main>

  {{-- Load UI JS ONCE from base layout (public path). Remove duplicate <script> from topbar/sidebar partials --}}
  <script defer src="{{ asset('property_owner/assets/js/ui_ofTopNSidebar.js') }}"></script>
</body>
</html>