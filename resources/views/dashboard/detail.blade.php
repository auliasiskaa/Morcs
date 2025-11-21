@extends('layouts.app')

@section('content')

  <div class="pagetitle">
    <h1>Detail Keluhan</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
        <li class="breadcrumb-item"><a href="/masalah">Keluhan</a></li>
        <li class="breadcrumb-item active">Detail Keluhan</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="container">
    <div class="card">
      <div class="card-body pt-4">

        @if(session('success'))
          <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        {{-- PROJECT --}}
        <div class="mb-3">
          <label class="form-label">Proyek</label>
          <div class="form-control bg-light">{{ $masalah->project }}</div>
        </div>

        {{-- TRACKER --}}
        <div class="mb-3">
          <label class="form-label">Pelacak</label>
          <div class="form-control bg-light">{{ $masalah->tracker }}</div>
        </div>

        <!-- SUBMISSION DATE -->
        <div class="mb-3">
          <label class="form-label">Tanggal Pengajuan</label>
          <div class="form-control bg-light">
              {{ $masalah->submission_date ? $masalah->submission_date->format('d/m/Y') : '-' }}
          </div>
      </div>

        <!-- START DATE -->
        <div class="mb-3">
          <label class="form-label">Tanggal Mulai</label>
          <div class="form-control bg-light">
              @if($masalah->start_date)
                  <span class="badge bg-success">{{ $masalah->start_date->format('d/m/Y') }}</span>
                  <small class="text-muted ms-2">Ditentukan oleh admin</small>
              @else
                  <span class="badge bg-secondary">Menunggu admin menentukan</span>
              @endif
          </div>
      </div>

        <!-- DUE DATE -->
        <div class="mb-3">
          <label class="form-label">Tanggal Target Selesai</label>
          <div class="form-control bg-light">
              @if($masalah->due_date)
                  @php
                      $isOverdue = $masalah->due_date->isPast() && $masalah->status !== 'Selesai';
                      $isNearDeadline = $masalah->due_date->diffInDays(now()) <= 3 && $masalah->status !== 'Selesai';
                  @endphp
                  <span class="badge {{ $isOverdue ? 'bg-danger' : ($isNearDeadline ? 'bg-warning' : 'bg-primary') }}">
                      {{ $masalah->due_date->format('d/m/Y') }}
                      @if($isOverdue)
                          (Terlambat)
                      @elseif($isNearDeadline)
                          (Mendesak)
                      @endif
                  </span>
                  <small class="text-muted ms-2">Ditentukan oleh admin</small>
              @else
                  <span class="badge bg-secondary">Menunggu admin menentukan</span>
              @endif
          </div>
      </div>

      <!-- Tambahkan setelah bagian STATUS di detail.blade.php -->
        <!-- STATUS -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <div class="form-control bg-light">
                <span class="badge {{ $masalah->status == 'Selesai' ? 'bg-success' : ($masalah->status == 'Diproses' ? 'bg-warning' : ($masalah->status == 'revisi' ? 'bg-info' : 'bg-danger')) }}">
                    {{ ucfirst($masalah->status) }}
                </span>
                @if($masalah->status == 'Selesai')
                    <small class="text-success ms-2">
                        <i class="bi bi-check-circle"></i> Keluhan telah diselesaikan
                    </small>
                @elseif($masalah->status == 'Diproses')
                    <small class="text-warning ms-2">
                        <i class="bi bi-clock"></i> Sedang dalam proses penanganan
                    </small>
                @elseif($masalah->status == 'revisi')
                    <small class="text-info ms-2">
                        <i class="bi bi-arrow-clockwise"></i> Memerlukan revisi
                    </small>
                @else
                    <small class="text-danger ms-2">
                        <i class="bi bi-exclamation-circle"></i> Menunggu penanganan
                    </small>
                @endif
            </div>
        </div>

        <!-- FORM UBAH STATUS KE REVISI -->
        @if($masalah->status !== 'revisi' && $masalah->status !== 'Selesai')
        <div class="mb-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h6 class="card-title text-warning">
                        <i class="bi bi-exclamation-triangle"></i> Perlu Revisi?
                    </h6>
                    <p class="card-text small">
                        Jika keluhan ini memerlukan revisi atau perubahan, Anda dapat mengubah statusnya.
                    </p>
                    <form action="{{ route('masalah.updateUserStatus', $masalah->id) }}" method="POST" 
                        onsubmit="return confirm('Apakah Anda yakin ingin mengubah status menjadi revisi?')">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="revisi">
                        <button type="submit" class="btn btn-warning btn-sm">
                            <i class="bi bi-arrow-clockwise"></i> Ubah ke Revisi
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif


        {{-- DESCRIPTION --}}
        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <div class="border rounded p-3 bg-white">
            {!! $masalah->description !!}
          </div>
        </div>

        <!-- IMAGES -->
        @if(!empty($masalah->images))
        <div class="mb-3">
            <label class="form-label">Gambar Terkait</label>
            <div class="row">
                @foreach($masalah->images as $index => $image)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <img src="{{ asset('storage/' . $image) }}" alt="Gambar {{ $index + 1 }}" 
                                 class="card-img-top" style="height: 200px; object-fit: cover;"
                                 data-bs-toggle="modal" data-bs-target="#imageModal{{ $index }}">
                            <div class="card-body p-2">
                                <small class="text-muted">Gambar {{ $index + 1 }}</small>
                            </div>
                        </div>
                        <!-- Modal untuk preview gambar -->
                        <div class="modal fade" id="imageModal{{ $index }}" tabindex="-1">
                          <div class="modal-dialog modal-lg">
                              <div class="modal-content">
                                  <div class="modal-header">
                                      <h5 class="modal-title">Gambar {{ $index + 1 }}</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                  </div>
                                  <div class="modal-body text-center">
                                      <img src="{{ asset('storage/' . $image) }}" alt="Gambar {{ $index + 1 }}" 
                                           class="img-fluid">
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              @endforeach
          </div>
      </div>
  @endif

        {{-- BUTTONS --}}
        <a href="{{ route('masalah.index') }}" class="btn btn-secondary">Kembali</a>

      </div>
    </div>
  </div>
@endsection
