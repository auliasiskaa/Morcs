@extends('layouts.app')

@section('content')


  <div class="pagetitle">
    <h1>Projek</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
        <li class="breadcrumb-item active">Projek</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Projek</h5>

            <!-- Table with stripped rows -->
            <table class="table datatable table-hover table-striped">
              <thead>
                <tr>
                  <th><b>#</b></th>
                  <th>Pelacak</th>
                  <th>Tanggal Pengajuan</th>
                  <th>Tanggal Mulai</th>
                  <th>Tanggal Selesai</th>
                  <th>Status</th>
                  <th>Deskripsi</th>
                  <th>Gambar</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($masalah as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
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
                <span class="badge {{ $item->status == 'Selesai' ? 'bg-success' : ($item->status == 'Diproses' ? 'bg-warning' : 'bg-danger') }}">
                    {{ $item->status }}
                </span>
            </td>
                  <td>{!! Str::limit(strip_tags($item->description), 100) !!}</td>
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
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center">Tidak ada data projek</td>
                </tr>
                @endforelse
              </tbody>
            </table>
            <!-- End Table with stripped rows -->

          </div>
        </div>

      </div>
    </div>
  </section>

@endsection
