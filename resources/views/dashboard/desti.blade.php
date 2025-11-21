@extends('layouts.app')

@section('content')

<section class="section dashboard">
    <div class="row">

      <!-- Left side columns -->
      <div class="col-lg-8">
        <div class="row">

          <!-- Sales Card -->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card sales-card">
              <div class="card-body">
                <h5 class="card-title">Total Keluhan Saya</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-file-earmark-text"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $masalah->count() }}</h6>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- End keluhan-->

          <!-- Keluhan belum selesai-->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card customers-card">
              <div class="card-body">
                <h5 class="card-title">Keluhan Belum Selesai</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-x-circle"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $masalah->where('status', 'Belum selesai')->count() }}</h6>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- End Keluhan Belum Selesai -->

          <!-- Keluhan diproses-->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card proses-card">
              <div class="card-body">
                <h5 class="card-title">Keluhan Diproses</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-repeat"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $masalah->where('status', 'Diproses')->count() }}</h6>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- End Keluhan diproses -->

          <!-- Keluhan selesai-->
          <div class="col-xxl-4 col-md-6">
            <div class="card info-card revenue-card">
              <div class="card-body">
                <h5 class="card-title">Keluhan Selesai</h5>
                <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard2-check"></i>
                  </div>
                  <div class="ps-3">
                    <h6>{{ $masalah->where('status', 'Selesai')->count() }}</h6>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- End Keluhan selesai -->

          <!-- Recent Sales -->
          <div class="col-12">
            <div class="card recent-sales overflow-auto">
              <div class="card-body">
                <h5 class="card-title">Keluhan Saya <span>| Terbaru</span></h5>

                <!-- Table with stripped rows -->
                <table class="table datatable table-hover table-striped">
                  <thead>
                    <tr>
                      <th><b>#</b></th>
                      <th>Pelacak</th>
                      <th>Tanggal Mulai</th>
                      <th>Tanggal Selesai</th>
                      <th>Deskripsi</th>
                      <th>Gambar</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($masalah as $item)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $item->tracker }}</td>
                      <td>{{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }}</td>
                      <td>{{ \Carbon\Carbon::parse($item->due_date)->format('d/m/Y') }}</td>
                      <td>{!! Str::limit(strip_tags($item->description), 50) !!}</td>
                      <td>
                        @if($item->images && is_array($item->images))
                          <div class="d-flex flex-wrap gap-1">
                            @foreach(array_slice($item->images, 0, 2) as $image)
                              <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail" style="max-height: 50px; max-width: 50px;">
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
                        <span class="badge {{ $item->status == 'Selesai' ? 'bg-success' : ($item->status == 'Diproses' ? 'bg-warning' : 'bg-danger') }}">
                          {{ $item->status }}
                        </span>
                      </td>
                      <td>
                        <div class="btn-group" role="group">
                          <a href="{{ route('masalah.show', $item->id) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i>
                          </a>
                          @if($item->status !== 'Selesai')
                            <a href="{{ route('tambahmasalah.edit', $item->id) }}" class="btn btn-sm btn-warning">
                              <i class="bi bi-pencil"></i>
                            </a>
                          @endif
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="8" class="text-center">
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
              <!-- End Table with stripped rows -->

              </div>
            </div>
          </div><!-- End Keluhan Pelanggan -->

        </div>
      </div><!-- End Left side columns -->

      <!-- Right side columns -->
      <div class="col-lg-4">
        <!-- Recent Activity -->
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Notifikasi <span>| Terbaru</span></h5>

            <div class="activity">
              @forelse ($notifications as $notification)
                @php
                  $data = is_string($notification->data) ? json_decode($notification->data, true) : $notification->data;
                @endphp
                <div class="activity-item d-flex">
                  <div class="activite-label">{{ $notification->created_at->diffForHumans() }}</div>
                  <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>
                  <div class="activity-content">
                    <a href="#" class="fw-bold text-dark">{{ $data['message'] ?? 'Notifikasi baru' }}</a>
                  </div>
                </div><!-- End activity item-->
              @empty
                <div class="activity-item d-flex">
                  <div class="activite-label">Tidak ada notifikasi baru</div>
                </div>
              @endforelse
            </div>
          </div>
        </div><!-- End Recent Activity -->
      </div><!-- End Right side columns -->

    </div>
</section>
@endsection
