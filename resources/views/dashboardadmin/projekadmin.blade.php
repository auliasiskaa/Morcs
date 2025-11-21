@extends('layouts.main')

@section('content')

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <!-- Page Title & Breadcrumb -->
      <div class="pagetitle">
        <h1>Projek</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboardadmin.dashboardadmin') }}">Home</a></li>
            <li class="breadcrumb-item active">Projek</li>
          </ol>
        </nav>
      </div>
      <!-- End Page Title -->

      <div class="card">
        <div class="card-body pt-4">
          <h5 class="card-title">Daftar Projek</h5>

          <!-- Tabel untuk menampilkan data -->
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
                <th>Prioritas</th>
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
                        <span class="badge bg-secondary">
                            <i class="bi bi-clock"></i> Belum ditentukan
                        </span>
                    @endif
                  </td>
                  <td>
                    @if($item->due_date)
                        @php
                            $isOverdue = $item->due_date->isPast() && $item->status !== 'Selesai';
                            $isNearDeadline = $item->due_date->diffInDays(now()) <= 3 && $item->status !== 'Selesai';
                        @endphp
                        <span class="badge {{ $isOverdue ? 'bg-danger' : ($isNearDeadline ? 'bg-warning' : 'bg-primary') }}">
                            {{ $item->due_date->format('d/m/Y') }}
                            @if($isOverdue)
                                <i class="bi bi-exclamation-triangle"></i>
                            @endif
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            <i class="bi bi-clock"></i> Belum ditentukan
                        </span>
                    @endif
                  </td>
                  <td>
                    <span class="badge {{ $item->status == 'Selesai' ? 'bg-success' : ($item->status == 'Diproses' ? 'bg-warning' : 'bg-danger') }}">
                        {{ $item->status }}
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
                    @if($item->prioritas == 'P1')
                        <span class="badge bg-danger">{{ $item->prioritas }}</span>
                    @elseif($item->prioritas == 'P2')
                        <span class="badge bg-warning text-dark">{{ $item->prioritas }}</span>
                    @elseif($item->prioritas == 'P3')
                        <span class="badge bg-success">{{ $item->prioritas }}</span>
                    @else
                        <span class="badge bg-secondary">Belum ditentukan</span>
                    @endif
                  </td>
                  <td>
                    <div class="d-flex gap-2">
                      <a href="{{ route('admin.masalah.show', $item->id) }}" 
                        class="btn btn-sm btn-primary" title="Detail & Edit">
                         <i class="bi bi-pencil"></i>
                      </a>                   
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="11" class="text-center">
                    <div class="py-4">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada keluhan yang masuk</p>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
          <!-- End Table -->

        </div>
      </div>

    </div>
  </div>
</section>

@endsection