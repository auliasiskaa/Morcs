<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Kegiatan - Morcs</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logo2.png" rel="icon">
  <link href="assets/img/logo2.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="d-flex flex-column min-vh-100">

  @extends('kerangka.master')
  <main id="main" class="main">
    <div class="pagetitle">
        <h1>Kegiatan</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
            <li class="breadcrumb-item active">Kegiatan</li>
          </ol>
        </nav>
      </div><!-- End Page Title -->

      <section class="section">
      <div class="row">
        <div class="card">
        <h5 class="card-title">Kegiatan</h5>
        <p>Dari 30/09/2024 sampai 29/10/2024</p>

        <div class="row mb-3">
          <div class="col-md-3">
            <label for="startDate" class="form-label">Tanggal Mulai</label>
            <input type="date" id="startDate" class="form-control">
          </div>
          <div class="col-md-3">
            <label for="endDate" class="form-label">Tanggal Akhir</label>
            <input type="date" id="endDate" class="form-control">
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button id="filterButton" class="btn btn-primary">Cari</button>
          </div>
        </div>

        <div class="activity-header">Hari Ini</div>
        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <!-- Gambar Profil -->
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/fe3ac07914ab86a2db32a4b8e354824b?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
        
            <!-- Konten Aktivitas -->
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">09:54 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold"> MORBIS - Feature #25696 </a> 
                    (Dev In Progress): Membuat database
                </div>
                <div class="activity-user text-muted">Abdullah Azzam</div>
            </div>
        </div>
        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <!-- Gambar Profil -->
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/230c4c638d11480c9ea4e3c1d70387e7?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
        
            <!-- Konten Aktivitas -->
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">09:54 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold">RS Krakatau Medika - Feature #24696 </a> 
                    (To Do): kunjungan rawat jalan , di tambah kolom2 tambahan yaitu tentang kebutuhan plafon dll
                </div>
                <div class="activity-user text-muted">Ficky Septian Ali</div>
            </div>
        </div>

        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <!-- Gambar Profil -->
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/0aa2a5a399cdc6fdb1d7aab515315282?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
        
            <!-- Konten Aktivitas -->
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">09:54 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold">RS Bhayangkara - Bug #25688</a> 
                    (Dev In Progress): pendaftaran MJKN tidak bisa muncul notif poli sedang tutup
                </div>
                <div class="activity-user text-muted">Y Mustaqim</div>
            </div>
        </div>
    
        <div class="activity-header">30/09/2024</div>
        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <!-- Gambar Profil -->
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/5673fd02c5478e4b7d95a23faa8a8409?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
        
            <!-- Konten Aktivitas -->
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">09:54 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold">RS Bedah Mitra Sehat Lamongan - Feature #25537</a> 
                    (Analyst In Progress): penambahan fitur edit pada menu assesmen gizi dan CPPT
                </div>
                <div class="activity-tags text-muted">
                    # Asesmen Gizi <br> # CPPT Gizi
                </div>
                <div class="activity-user text-muted">Moch. Shidqul Ahdi</div>
            </div>
        </div>
        
        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <!-- Gambar Profil -->
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/a2c7477e3fa6fe3e50519f6356161774?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
        
            <!-- Konten Aktivitas -->
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">12:11 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold">RS Bedah Mitra Sehat Lamongan - Support #25699</a> 
                    (New): Update tarif harga nebu dari bangsal z.interna
                </div>
                <div class="activity-tags text-muted">
                    # Asesmen Gizi <br> # CPPT Gizi
                </div>
                <div class="activity-user text-muted">Faizal Ardiansyah</div>
            </div>
        </div>

        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <!-- Gambar Profil -->
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/fe3ac07914ab86a2db32a4b8e354824b?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
        
            <!-- Konten Aktivitas -->
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">11:11 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold">MORBIS Feature - #25698</a> 
                    (Feedback): Menghubungkan bootrsap ke dalam laravel
                </div>
                <div class="activity-user text-muted">Abdullah Azzam</div>
            </div>
        </div>
        
        <!-- Aktivitas Lain -->
        <div class="activity-item d-flex mb-3 p-2 border rounded align-items-start">
            <div class="activity-icon me-3">
                <img src="https://www.gravatar.com/avatar/bb28cb741f1f485af362f51fb4fdf8c4?rating=PG&size=24&default=robohash" 
                     alt="User" class="rounded-circle" width="48" height="48">
            </div>
            <div class="activity-content">
                <div class="activity-time text-muted mb-1">09:54 AM</div>
                <div class="activity-title">
                    <a href="#" class="text-primary fw-bold">RS Bratanata Jambi - Feature #23931</a> 
                    (Testing in Progress): LAPORAN REALISASI PENDAPATAN V4
                </div>
                <div class="activity-user text-muted">Novitasari 02</div>
            </div>
            
            
        </div>
    </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

 @include('layouts.footer')

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
