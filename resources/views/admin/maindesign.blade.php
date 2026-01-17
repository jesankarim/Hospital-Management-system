<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Corona Admin</title>

  <!-- plugins:css -->
  <link rel="stylesheet" href="{{ asset('admin_end/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin_end/assets/vendors/css/vendor.bundle.base.css') }}">

  <!-- Plugin css -->
  <link rel="stylesheet" href="{{ asset('admin_end/assets/vendors/jvectormap/jquery-jvectormap.css') }}">
  <link rel="stylesheet" href="{{ asset('admin_end/assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin_end/assets/vendors/owl-carousel-2/owl.carousel.min.css') }}">

  <!-- Layout styles -->
  <link rel="stylesheet" href="{{ asset('admin_end/assets/css/style.css') }}">
  <link rel="shortcut icon" href="{{ asset('admin_end/assets/images/favicon.png') }}" />
</head>

<body>
<div class="container-scroller">

  <!-- SIDEBAR -->
  <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
      <a class="sidebar-brand brand-logo" href="#"><img src="{{ asset('assets/images/logo.svg') }}" /></a>
      <a class="sidebar-brand brand-logo-mini" href="#"><img src="{{ asset('assets/images/logo-mini.svg') }}" /></a>
    </div>

    <ul class="nav">
      <li class="nav-item menu-items">
        <a class="nav-link" data-toggle="collapse" href="#auth">
          <span class="menu-icon"><i class="mdi mdi-security"></i></span>
          <span class="menu-title">User Pages</span>
          <i class="menu-arrow"></i>
        </a>

        <div class="collapse" id="auth">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('add_doctor') }}">Add Doctor</a>
            </li>
          </ul>
        </div>
      </li>
    </ul>
  </nav>
  <!-- SIDEBAR END -->

  <div class="container-fluid page-body-wrapper">

    <!-- NAVBAR -->
    <nav class="navbar p-0 fixed-top d-flex flex-row">
      <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="mdi mdi-menu"></span>
        </button>

        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown">
              <div class="navbar-profile">
                <p class="mb-0 d-none d-sm-block navbar-profile-name">Admin</p>
              </div>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item">Logout</button>
              </form>
            </div>
          </li>
        </ul>
      </div>
    </nav>
    <!-- NAVBAR END -->

    <!-- MAIN PANEL -->
    <div class="main-panel">
      <div class="content-wrapper">
        @yield('add_doctor')
      </div>
    </div>
    <!-- MAIN PANEL END -->

  </div>
</div>

<!-- JS -->
<script src="{{ asset('admin_end/assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('admin_end/assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('admin_end/assets/js/misc.js') }}"></script>
</body>
</html>
