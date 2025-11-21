@extends('layouts.app')

@section('content')

    <div class="pagetitle">
      <h1>Keluhan</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/dashboardadmin">Home</a></li>
          <li class="breadcrumb-item active">Keluhan</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Keluhan</h5>

                <!-- Notifikasi Sukses -->
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

              <div class="d-flex justify-content-start mb-3">
                <a href="/tambahkeluhan" class="btn btn-primary">
                  <i class="bi bi-plus"></i> Tambah Data Keluhan
                </a>
              </div>

              <!-- Tabel untuk menampilkan data -->
<div class="table-responsive">
  <table class="table datatable table-hover table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Proyek</th>
            <th>Pelacak</th>
            <th>Tanggal Pengajuan</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Status</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($masalah as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->project }}</td>
            <td>{{ $item->tracker }}</td>
            <td>
              <span class="badge bg-info">
                  {{ $item->submission_date ? $item->submission_date->format('d/m/Y') : '-' }}
              </span>
            </td>
            <td>
              @if($item->start_date)
                  <span class="badge bg-success">{{ $item->start_date->format('d/m/Y') }}</span>
              @else
                  <span class="badge bg-secondary">Belum ditentukan</span>
              @endif
            </td>
            <td>
              @if($item->due_date)
                  <span class="badge bg-warning">{{ $item->due_date->format('d/m/Y') }}</span>
              @else
                  <span class="badge bg-secondary">Belum ditentukan</span>
              @endif
            </td>
            <td>
                <span class="badge {{ $item->status == 'Selesai' ? 'bg-success' : ($item->status == 'Diproses' ? 'bg-warning' : ($item->status == 'revisi' ? 'bg-info' : 'bg-danger')) }}">
                    {{ ucfirst($item->status) }}
                </span>
            </td>
            <td>{!! Str::limit(strip_tags($item->description), 50) !!}</td>
            <td>
              @if($item->images && is_array($item->images))
                  <div class="d-flex flex-wrap gap-1">
                      @foreach(array_slice($item->images, 0, 2) as $image)
                          <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="max-height: 50px;">
                      @endforeach
                      @if(count($item->images) > 2)
                          <span class="badge bg-secondary">+{{ count($item->images) - 2 }}</span>
                      @endif
                  </div>
              @else
                  <span class="text-muted">-</span>
              @endif
            </td>
            <td>
              <div class="d-flex gap-1">
                  <!-- Button Detail -->
                  <a href="{{ route('masalah.show', $item->id) }}" class="btn btn-info btn-sm">
                      <i class="bi bi-eye"></i>
                  </a>

                  <!-- Button Edit -->
                  @if(!$item->start_date || !$item->due_date || $item->status !== 'Selesai')
                      <a href="{{ route('tambahmasalah.edit', $item->id) }}" class="btn btn-warning btn-sm">
                          <i class="bi bi-pencil"></i>
                      </a>
                  @endif
              </div>
            </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center">
            <div class="py-4">
                <i class="bi bi-inbox display-4 text-muted"></i>
                <p class="text-muted mt-2">Belum ada keluhan yang dibuat</p>
                <a href="{{ route('tambahmasalah.index') }}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Tambah Keluhan
                </a>
            </div>
        </td>
        </tr>
        @endforelse
    </tbody>
  </table>
</div>
<!-- End Table -->

              <!-- End Table with stripped rows -->

            </div>
          </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->
   @endsection
