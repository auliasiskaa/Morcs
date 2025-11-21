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

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title', 'Dashboard - Morcs')</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link rel="icon" href="{{ asset('assets/img/logo2.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo2.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/logo2.png') }}" alt="">
                <span class="d-none d-lg-block">Morcs</span>
            </a>
            <i class="bi bi-menu-button-wide toggle-sidebar-btn"></i>
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item d-block d-lg-none">
                    <a class="nav-link nav-icon search-bar-toggle " href="#">
                        <i class="bi bi-search"></i>
                    </a>
                </li>

                <!-- Notifikasi Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell"></i>
                        <span class="badge bg-primary badge-number">{{ $notifications->count() }}</span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
                        <li class="dropdown-header">
                            Kamu punya {{ $notifications->count() }} notifikasi baru
                            <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">Lihat
                                    semua</span></a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        @forelse ($notifications as $notification)
                            @php
                                $data = is_string($notification->data)
                                    ? json_decode($notification->data, true)
                                    : $notification->data;
                            @endphp
                            <li class="notification-item">
                                <i class="bi bi-exclamation-circle text-warning"></i>
                                <div>
                                    <h4>{{ $data['message'] ?? 'Notifikasi baru' }}</h4>
                                    <p>{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                        @empty
                            <li class="notification-item">
                                <div class="text-center">
                                    <p>Tidak ada notifikasi baru</p>
                                </div>
                            </li>
                        @endforelse

                        <li class="dropdown-footer">
                            <form action="{{ route('notifications.markAllAsRead') }}" method="POST"
                                style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-link">Tandai sebagai dibaca</button>
                            </form>
                        </li>
                    </ul>
                </li>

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
                            <a class="dropdown-item d-flex align-items-center" href="/profileadmin">
                                <i class="bi bi-person"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <i class="bi bi-question-circle"></i>
                                <span>Need Help?</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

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
        </nav>
    </header>

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a class="nav-link collapsed" href="/dashboardadmin">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="/projekadmin">
                    <i class="bi bi-clipboard-data"></i>
                    <span>Projek</span>
                </a>
            </li>

            <li class="nav-heading">Pages</li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="/dataclient">
                    <i class="bi bi-person"></i>
                    <span>Data Client</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="/profileadmin">
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </li>
            @php $chatUnread = $chatUnread ?? 0; @endphp
            <li class="nav-item">
                <a class="nav-link collapsed" href="{{ route('chatadmin.index') }}">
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

    <!-- ======= Main Content ======= -->
    <main id="main" class="main">
        @yield('content')
    </main>

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; Copyright <strong><span>Morcs</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
            Designed by <a href="https://bootstrapmade.com/">Morcs</a>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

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
