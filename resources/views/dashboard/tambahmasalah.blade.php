<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Tambah Keluhan - Morcs</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/logo2.png" rel="icon">
    <link href="assets/img/logo2.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">

    <!-- QuillJS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

@extends('layouts.app')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Tambah Keluhan</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                <li class="breadcrumb-item"><a href="/masalah">Keluhan</a></li>
                <li class="breadcrumb-item active">Tambah Keluhan</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <div class="container">
        <div class="card">
            <div class="card-body pt-4">
                <form action="{{ route('tambahmasalah.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if(session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Kolom Proyek -->
                    <div class="mb-3">
                        <label class="form-label">Proyek</label>
                        <input type="text" class="form-control" value="{{ $user->name }}" readonly
                            style="background-color: #f8f9fa; cursor: not-allowed;">
                    </div>

                    <!-- Container untuk banyak masalah -->
                    <div id="masalah-container">
                        <div class="masalah-item border rounded p-3 mb-3">

                            <!-- Pelacak -->
                            <div class="mb-3">
                                <label class="form-label">Pelacak</label>
                                <select class="form-select" name="masalah[0][tracker]" required>
                                    <option value="">-- Pilih Pelacak --</option>
                                    <option value="Bug">Bug</option>
                                    <option value="Revisi">Revisi</option>
                                    <option value="Feature">Feature</option>
                                </select>
                            </div>

                            <!-- Tanggal -->
                            <div class="mb-3">
                                <label class="form-label">Tanggal Pengajuan</label>
                                <input type="date" class="form-control" name="masalah[0][submission_date]"
                                    value="{{ date('Y-m-d') }}" required min="{{ date('Y-m-d') }}">
                                <div class="form-text">Tanggal mulai & selesai ditentukan admin</div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <div class="editor-container" style="height: 150px;"></div>
                                <input type="hidden" name="masalah[0][description]" class="description-input">
                            </div>

                            <!-- Upload Gambar -->
                            <div class="mb-3">
                                <label class="form-label">Upload Gambar</label>
                                <input type="file" class="form-control images-input" name="masalah[0][images][]"
                                    accept="image/*" multiple>
                                <div class="preview-container mt-2 d-flex flex-wrap gap-2"></div>
                            </div>

                            <button type="button" class="btn btn-danger btn-sm remove-masalah">Hapus Masalah</button>
                        </div>
                    </div>

                    <button type="button" id="add-masalah" class="btn btn-primary mb-3">+ Tambah Masalah</button>
                    <br>
                    <button type="submit" class="btn btn-success">Simpan Semua</button>
                    <a href="{{ route('masalah.index') }}" class="btn btn-danger">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        let masalahIndex = 1;
        let quillEditors = [];

        // init quill pertama
        document.querySelectorAll('.editor-container').forEach((container, i) => {
            const quill = new Quill(container, {
                theme: 'snow',
                placeholder: 'Tulis keluhan di sini...'
            });
            quillEditors.push(quill);
        });

        // tambah masalah baru
        document.getElementById('add-masalah').addEventListener('click', function () {
            const container = document.getElementById('masalah-container');
            const newItem = document.querySelector('.masalah-item').cloneNode(true);

            // reset value dan update name
            newItem.querySelectorAll('input, textarea, select').forEach((el) => {
                if (el.classList.contains('description-input')) {
                    el.value = '';
                }
                if (el.classList.contains('images-input')) {
                    el.value = '';
                }
                el.name = el.name.replace(/\[\d+\]/, `[${masalahIndex}]`);
            });

            // kosongkan preview gambar
            newItem.querySelector('.preview-container').innerHTML = '';

            container.appendChild(newItem);

            // inisialisasi editor baru
            const editorContainer = newItem.querySelector('.editor-container');
            const quill = new Quill(editorContainer, {
                theme: 'snow',
                placeholder: 'Tulis keluhan di sini...'
            });
            quillEditors.push(quill);

            masalahIndex++;
        });

        // hapus masalah
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-masalah')) {
                if (document.querySelectorAll('.masalah-item').length > 1) {
                    e.target.closest('.masalah-item').remove();
                } else {
                    alert("Minimal harus ada 1 masalah.");
                }
            }
        });

        // handle submit: simpan isi quill ke hidden input
        document.querySelector('form').addEventListener('submit', function () {
            document.querySelectorAll('.masalah-item').forEach((item, index) => {
                const descInput = item.querySelector('.description-input');
                descInput.value = quillEditors[index].root.innerHTML;
            });
        });

        // preview gambar
        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('images-input')) {
                const previewContainer = e.target.closest('.masalah-item').querySelector('.preview-container');
                previewContainer.innerHTML = '';
                Array.from(e.target.files).forEach((file) => {
                    if (!file.type.startsWith('image/')) return;
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        const img = document.createElement('img');
                        img.src = ev.target.result;
                        img.classList.add('img-thumbnail');
                        img.style.maxHeight = '100px';
                        previewContainer.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>
</main>
</body>
</html>
