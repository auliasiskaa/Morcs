<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Keluhan - Morcs</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicon -->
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

  <!-- CDN CSS (Quill) -->
  <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

  <!-- CDN JS (Quill) -->
  <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

  @extends('layouts.app')
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Edit Keluhan</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
          <li class="breadcrumb-item"><a href="/masalah">Keluhan</a></li>
          <li class="breadcrumb-item active">Edit Keluhan</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    
    <div class="container">
      <!-- CARD UNTUK UBAH STATUS (TERPISAH) -->
      @if($data->status !== 'revisi' && $data->status !== 'Selesai')
      <div class="card mb-3">
        <div class="card-body">
          <div class="alert alert-warning">
            <h6 class="alert-heading">
              <i class="bi bi-exclamation-triangle"></i> Perlu Revisi?
            </h6>
            <p class="mb-2">Jika keluhan ini memerlukan revisi atau perubahan, Anda dapat mengubah statusnya terlebih dahulu.</p>
            <form action="{{ route('masalah.updateUserStatus', $data->id) }}" method="POST" 
      onsubmit="return confirm('Apakah Anda yakin ingin mengubah status menjadi revisi?')" 
      style="display: inline;">
    @csrf
    @method('PUT')
    <input type="hidden" name="status" value="revisi">
    <input type="hidden" name="from_edit" value="1">
    <button type="submit" class="btn btn-warning btn-sm">
        <i class="bi bi-arrow-clockwise"></i> Ubah ke Revisi
    </button>
</form>

          </div>
        </div>
      </div>
      @elseif($data->status === 'revisi')
      <div class="card mb-3">
        <div class="card-body">
          <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            <strong>Status Revisi:</strong> Keluhan ini sudah ditandai untuk revisi. Admin akan meninjau kembali.
          </div>
        </div>
      </div>
      @endif

      <!-- CARD UNTUK EDIT DATA -->
      <div class="card">
        <div class="card-body pt-4">
          <form action="{{ route('masalah.update', $data->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
            @csrf
            @method('PUT')

            @if(session('success'))
              <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @if($data->start_date && $data->due_date)
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    <strong>Informasi:</strong> Keluhan ini sudah dijadwalkan oleh admin. 
                    Anda hanya dapat mengubah deskripsi dan gambar.
                </div>
            @endif

            <!-- STATUS SAAT INI (READ ONLY) -->
            <div class="mb-3">
              <label class="form-label">Status Saat Ini</label>
              <div class="form-control bg-light">
                  <span class="badge {{ $data->status == 'Selesai' ? 'bg-success' : ($data->status == 'Diproses' ? 'bg-warning' : ($data->status == 'revisi' ? 'bg-info' : 'bg-danger')) }}">
                      {{ ucfirst($data->status) }}
                  </span>
              </div>
            </div>

            {{-- PROJECT --}}
            <div class="mb-3">
                <label for="project" class="form-label">Proyek</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="project" id="project" 
                           value="{{ $user->name }}" readonly 
                           style="background-color: #f8f9fa; cursor: not-allowed;">
                    <span class="input-group-text">
                        <i class="bi bi-lock-fill text-muted"></i>
                    </span>
                </div>
                <small class="text-muted">Proyek otomatis diisi berdasarkan nama user yang sedang login</small>
            </div>

            <!-- TRACKER -->
            <div class="mb-3">
              <label for="tracker" class="form-label">Pelacak</label>
              <select class="form-select" name="tracker" id="tracker" required 
                      {{ $data->start_date ? 'disabled' : '' }}>
                  <option value="">-- Pilih Pelacak --</option>
                  <option value="Bug" {{ $data->tracker == 'Bug' ? 'selected' : '' }}>Bug</option>
                  <option value="Revisi" {{ $data->tracker == 'Revisi' ? 'selected' : '' }}>Revisi</option>
                  <option value="Feature" {{ $data->tracker == 'Feature' ? 'selected' : '' }}>Feature</option>
              </select>
              @if($data->start_date)
                  <input type="hidden" name="tracker" value="{{ $data->tracker }}">
                  <div class="form-text">Tidak dapat diubah karena sudah dijadwalkan admin</div>
              @endif
            </div>

            <!-- SUBMISSION DATE -->
            <div class="mb-3">
              <label for="submission_date" class="form-label">Tanggal Pengajuan</label>
              <input type="date" class="form-control" name="submission_date" id="submission_date" 
                     value="{{ $data->submission_date ? $data->submission_date->format('Y-m-d') : '' }}" 
                     required {{ $data->start_date ? 'readonly' : '' }}>
              @if($data->start_date)
                  <div class="form-text">Tidak dapat diubah karena sudah dijadwalkan admin</div>
              @endif
            </div>

            <!-- INFO JADWAL ADMIN -->
            @if($data->start_date || $data->due_date)
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Mulai (Ditentukan Admin)</label>
                    <div class="form-control bg-light">
                        {{ $data->start_date ? $data->start_date->format('d/m/Y') : 'Belum ditentukan' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Target Selesai (Ditentukan Admin)</label>
                    <div class="form-control bg-light">
                        {{ $data->due_date ? $data->due_date->format('d/m/Y') : 'Belum ditentukan' }}
                    </div>
                </div>
            </div>
            @endif

            {{-- DESCRIPTION --}}
            <div class="mb-3">
              <label for="description" class="form-label">Deskripsi</label>
              <div id="editor-container" style="height: 200px;">{!! $data->description !!}</div>
              <input type="hidden" name="description" id="description" value="{!! htmlspecialchars($data->description) !!}">
            </div>

            {{-- IMAGE UPLOAD --}}
            @if(!empty($data->images))
                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini</label>
                        <div class="d-flex flex-wrap gap-3" id="existing-images">
                            @foreach($data->images as $index => $image)
                                <div class="position-relative" id="image-{{ $index }}">
                                    <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="max-height: 150px;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                            onclick="removeExistingImage('{{ $image }}', {{ $index }})">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- NEW IMAGES -->
                <div class="mb-3">
                  <label for="images" class="form-label">Tambah Gambar Baru</label>
                  <input type="file" class="form-control" name="images[]" id="images" accept="image/*" multiple>
                  <div id="preview-container" class="mt-3 d-flex flex-wrap gap-3"></div>
              </div>

            {{-- BUTTONS --}}
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-success">Simpan Perubahan</button>
              <a href="{{ route('masalah.index') }}" class="btn btn-danger">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </main>

  {{-- QUILL + SCRIPT --}}
  <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
  <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

  <script>
    let quill;
    
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Quill
        quill = new Quill('#editor-container', {
            theme: 'snow',
            placeholder: 'Tulis deskripsi keluhan...',
            modules: {
                toolbar: {
                    container: [
                        [{ 'header': [1, 2, false] }],
                        ['bold', 'italic', 'underline'],
                        ['image'],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['clean']
                    ],
                    handlers: {
                        image: function () {
                            const input = document.createElement('input');
                            input.setAttribute('type', 'file');
                            input.setAttribute('accept', 'image/*');
                            input.click();
                            input.onchange = function () {
                                const file = input.files[0];
                                const formData = new FormData();
                                formData.append('image', file);

                                fetch("{{ route('image.upload') }}", {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    body: formData
                                })
                                .then(res => res.json())
                                .then(res => {
                                    if (res.url) {
                                        const range = quill.getSelection();
                                        quill.insertEmbed(range.index, 'image', res.url);
                                    }
                                })
                                .catch(() => alert("Upload gagal."));
                            };
                        }
                    }
                }
            }
        });

        // Set konten awal dari data yang ada
        const existingContent = `{!! addslashes($data->description ?? '') !!}`;
        if (existingContent) {
            quill.root.innerHTML = existingContent;
        }

        // Update hidden input saat konten berubah
        quill.on('text-change', function() {
            document.getElementById('description').value = quill.root.innerHTML;
        });

        // Pastikan konten tersimpan saat submit
        document.getElementById('editForm').addEventListener('submit', function(e) {
            document.getElementById('description').value = quill.root.innerHTML;
        });
    });

    // Preview new images
    const imageInput = document.getElementById('images');
    const previewContainer = document.getElementById('preview-container');
    imageInput.addEventListener('change', function () {
        previewContainer.innerHTML = '';
        Array.from(this.files).forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const wrapper = document.createElement('div');
                wrapper.classList.add('position-relative');
                const img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('img-thumbnail');
                img.style.maxHeight = '150px';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.innerHTML = '<i class="bi bi-x"></i>';
                removeBtn.className = 'btn btn-sm btn-danger position-absolute top-0 end-0';
                removeBtn.style.zIndex = '10';
                removeBtn.onclick = function () {
                    wrapper.remove();
                    removeImageAtIndex(index);
                };
                                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                previewContainer.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    });

    function removeImageAtIndex(removeIndex) {
        const dt = new DataTransfer();
        const input = document.getElementById('images');
        const { files } = input;
        Array.from(files).forEach((file, index) => {
            if (index !== removeIndex) {
                dt.items.add(file);
            }
        });
        input.files = dt.files;
    }

    // Remove existing image
    function removeExistingImage(imagePath, index) {
        if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
            fetch(`/masalah/image/delete/{{ $data->id }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ path: imagePath })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`image-${index}`).remove();
                } else {
                    alert('Gagal menghapus gambar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }
    }
  </script>
</body>
</html>
