<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Dashboard - Morcs')</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Styles -->
    <style>
        .input-group .form-control {
            border-right: 0;
        }

        .input-group-append .input-group-text {
            background-color: #fff;
            border-left: 0;
            cursor: pointer;
        }

        /* Batas tinggi dropdown notifikasi di header */
        .dropdown-menu.notifications {
            max-height: 350px;
            /* bisa kamu atur misal 300-400px */
            overflow-y: auto;
        }

        /* Tambahan: scrollbar lebih halus */
        .dropdown-menu.notifications::-webkit-scrollbar {
            width: 6px;
        }

        .dropdown-menu.notifications::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 4px;
        }

        .dropdown-menu.notifications::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 0, 0, 0.35);
        }
    </style>

    <!-- Favicons -->
    <link rel="icon" href="{{ asset('assets/img/logo2.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo2.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700"
        rel="stylesheet">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/quill/quill.bubble.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/remixicon/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/simple-datatables/style.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Font Awesome & Bootstrap Icons CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    @yield('styles')
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="/dashboard" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/logo2.png') }}" alt="">
                <span class="d-none d-lg-block">Morcs</span>
            </a>
            <i class="bi bi-menu-button-wide toggle-sidebar-btn"></i>
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item d-block d-lg-none">
                    <a class="nav-link nav-icon search-bar-toggle" href="#">
                        <i class="bi bi-search"></i>
                    </a>
                </li>

                <!-- Notification Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        @php
                            // Ambil 5 notifikasi yang belum dibaca
                            $notifications = auth()
                                ->user()
                                ->notifications()
                                ->whereNull('read_at')
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                        @endphp
                        <span class="badge bg-primary badge-number">{{ $notifications->count() }}</span>
                    </a><!-- End Notification Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
                        @php
                            // Ambil 5 notifikasi yang belum dibaca
                            $notifications = auth()
                                ->user()
                                ->notifications()
                                ->whereNull('read_at')
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();
                        @endphp
                        <li class="dropdown-header">
                            Kamu punya {{ $notifications->count() }} notifikasi baru
                            <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">Lihat
                                    semua</span></a>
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
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                        @endforeach



                        <li class="dropdown-footer">
                            <form action="{{ route('notifications.markAllAsRead') }}" method="POST"
                                style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-link">Tandai sebagai dibaca</button>
                            </form>
                        </li>
                    </ul><!-- End Notification Dropdown Items -->
                </li><!-- End Notification Nav -->

                <!-- Profile Dropdown -->
                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0 dropdown-toggle" href="#"
                        data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->getProfileImageUrl() }}" alt="Profile" class="rounded-circle"
                            style="width: 36px; height: 36px; object-fit: cover;">
                        <span class="d-none d-md-block ps-2">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                        <li class="dropdown-header">
                            <h6>{{ Auth::user()->name }}</h6>
                            <span>{{ Auth::user()->role ?? 'User' }}</span>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="/profile">
                                <i class="bi bi-person"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="/pages-faq.html">
                                <i class="bi bi-question-circle"></i>
                                <span>Need Help?</span>
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </header>
    <!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link collapsed" href="/dashboard">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="/masalah">
                    <i class="bi bi-bar-chart"></i>
                    <span>Keluhan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="/projek">
                    <i class="bi bi-clipboard-data"></i>
                    <span>Projek</span>
                </a>
            </li>

            <li class="nav-heading">Pages</li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="/profile">
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </li>
            @php $chatUnread = $chatUnread ?? 0; @endphp
            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('chat.index') }}">
                    <i class="bi bi-chat-dots position-relative">
                        @if ($chatUnread > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $chatUnread }}
                            </span>
                        @endif
                    </i>
                    <span>Chat</span>
                </a>
            </li>
        </ul>
    </aside>
    <!-- End Sidebar -->

    <!-- ======= Main Content ======= -->
    <main id="main" class="main">
        @yield('content')
    </main>
    <!-- End Main -->

    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; Copyright <strong><span>Morcs</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
            Designed by <a href="https://bootstrapmade.com/">Morcs</a>
        </div>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS -->
    <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/quill.js') }}"></script>
    <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function triggerDropdown(selectId) {
            const selectElement = document.getElementById(selectId);
            if (selectElement) {
                selectElement.focus();
                selectElement.click();
            }
        }
    </script>

    @yield('scripts')
</body>

</html>
