<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    .input-group .form-control {
    border-right: 0;
}

.input-group-append .input-group-text {
    background-color: #fff;
    border-left: 0;
    cursor: pointer;
}
 </style>
 
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Dashboard - Morcs</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
<link rel="icon" href="{{ asset('assets/img/logo2.png') }}">
<link rel="apple-touch-icon" href="{{ asset('assets/img/logo2.png') }}">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

<!-- Vendor CSS Files -->
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/quill/quill.snow.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/quill/quill.bubble.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/remixicon/remixicon.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/simple-datatables/style.css') }}">

<!-- Main CSS File -->
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">


  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/dashboard" class="logo d-flex align-items-center">
        <img src="assets/img/logo2.png" alt="">
        <span class="d-none d-lg-block">Morcs</span>
      </a>
      <i class="bi bi-menu-button-wide toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->
        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">{{ auth()->user()->notifications()->whereNull('read_at')->count() }}</span>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
              <li class="dropdown-header">
                Kamu punya {{ $notifications->count() }} notifikasi baru
                <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">Lihat semua</span></a>
            </li>
              <li>
                <hr class="dropdown-divider">
              </li>
  
              @foreach ($notifications as $notification)
          <li class="notification-item">
              <i class="bi bi-info-circle text-primary"></i>
              <div>
                  <h4>{{ $notification->data['message'] }}</h4> <!-- Akses pesan dari data -->
                  <p>{{ $notification->created_at->diffForHumans() }}</p> <!-- Waktu notifikasi -->
              </div>
          </li>
          <li><hr class="dropdown-divider"></li>
      @endforeach
  
      <li class="dropdown-footer">
        <form action="{{ route('notifications.markAllAsRead') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-link">Tandai sebagai dibaca</button>
        </form>
    </li>
  
            </ul><!-- End Notification Dropdown Items -->
        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">
  <a class="nav-link nav-profile d-flex align-items-center pe-0 dropdown-toggle" href="#" data-bs-toggle="dropdown">
    <img src="{{ Auth::user()->getProfileImageUrl() }}" alt="Profile" class="rounded-circle" style="width: 36px; height: 36px; object-fit: cover;">
    <span class="d-none d-md-block ps-2">{{ Auth::user()->name }}</span>
  </a>
  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
    <li class="dropdown-header">
      <h6>{{ Auth::user()->name }}</h6>
      <span>{{ Auth::user()->role ?? 'User' }}</span>
    </li>
    <li><hr class="dropdown-divider"></li>

    <li>
      <a class="dropdown-item d-flex align-items-center" href="/profile">
        <i class="bi bi-person"></i>
        <span>My Profile</span>
      </a>
    </li>
    <li><hr class="dropdown-divider"></li>

    <li>
      <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
        <i class="bi bi-question-circle"></i>
        <span>Need Help?</span>
      </a>
    </li>
    <li><hr class="dropdown-divider"></li>

    <li>
      @auth
        <form action="{{ route('logout') }}" method="post" class="d-flex align-items-center">
          @csrf
          <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Log Out</span>
          </button>
        </form>
      @endauth
    </li>
  </ul>
</li>


      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link collapsed" href="/dashboard">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="/masalah">
          <i class="bi bi-bar-chart"></i>
            <span>Keluhan</span>
        </a>
      </li><!-- End Proyek Nav -->
      <li class="nav-item">
        <a class="nav-link collapsed" href="/projek">
          <i class="bi bi-clipboard-data"></i>
            <span>Projek</span>
        </a>
        <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav"></ul>
      </li><!-- End Proyek Nav -->
      
      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="/profile">
          <i class="bi bi-person"></i>
          <span>Profile</span>
        </a>
      </li><!-- End Profile Page Nav -->


    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">
    @yield('content')
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/quill/quill.js') }}"></script>
<script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
<script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

<!-- Template Main JS File -->
<script src="{{ asset('assets/js/main.js') }}"></script>

<!-- External Libraries -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


  <script>
    function triggerDropdown(selectId) {
        // Mendapatkan elemen <select> berdasarkan ID
        const selectElement = document.getElementById(selectId);
        if (selectElement) {
            // Fokuskan pada elemen dropdown
            selectElement.focus();
            // Buka dropdown (beberapa browser memerlukan ini untuk memicu interaksi)
            selectElement.click();
        }
    }
</script>


</body>

</html>

