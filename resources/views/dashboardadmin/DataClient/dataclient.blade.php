@extends('layouts.main')

@section('content')
<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="pagetitle">
        <h1>Data Client</h1>
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboardadmin.dashboardadmin') }}">Home</a></li>
            <li class="breadcrumb-item active">Data Client</li>
          </ol>
        </nav>
      </div>

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Daftar Akun Client</h5>

          @if (session('success'))
            <div class="alert alert-success" role="alert">
              {{ session('success') }}
            </div>
          @endif

          <div class="d-flex justify-content-start mb-3">
            <a href="{{ route('dataclient.create') }}" class="btn btn-primary">
              <i class="bi bi-plus"></i> Tambah Akun
            </a>
          </div>

          <table class="table datatable table-hover table-striped align-middle">
            <thead>
              <tr>
                <th><b>No</b></th>
                <th>Nama Client</th>
                <th>Email</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($clients as $client)
                @php
                  // label fasilitas & kategori RS
                  $facility = $client->facility_type; // rumah_sakit | klinik | puskesmas | null
                  $hosp     = $client->hospital_type; // swasta | negeri | bumn | internasional | null

                  $label = match ($facility) {
                      'rumah_sakit' => match ($hosp) {
                          'swasta'        => 'Rumah Sakit Swasta',
                          'negeri'        => 'Rumah Sakit Negeri',
                          'bumn'          => 'Rumah Sakit BUMN',
                          'internasional' => 'Rumah Sakit Internasional',
                          default         => 'Rumah Sakit',
                      },
                      'klinik'      => 'Klinik',
                      'puskesmas'   => 'Puskesmas',
                      default       => ucfirst($client->status ?? '—'), // fallback ke status lama bila ada
                  };

                  // warna badge
                  $badgeClass = match (true) {
                      $facility === 'rumah_sakit' && $hosp === 'swasta'        => 'bg-primary',
                      $facility === 'rumah_sakit' && $hosp === 'negeri'        => 'bg-success',
                      $facility === 'rumah_sakit' && $hosp === 'bumn'          => 'bg-warning text-dark',
                      $facility === 'rumah_sakit' && $hosp === 'internasional' => 'bg-info text-dark',
                      $facility === 'klinik'                                    => 'bg-secondary',
                      $facility === 'puskesmas'                                 => 'bg-dark',
                      default                                                   => 'bg-secondary',
                  };
                @endphp

                <tr>
                  <td>{{ ($clients->currentPage()-1)*$clients->perPage()+$loop->iteration }}</td>
                  <td>{{ $client->name }}</td>
                  <td>{{ $client->email }}</td>
                  <td><span class="badge {{ $badgeClass }}">{{ $label }}</span></td>
                  <td>{{ optional($client->created_at)->format('d-m-Y') }}</td>
                  <td class="d-flex gap-1">
                    <a href="{{ route('dataclient.edit', $client->id) }}" class="btn btn-primary btn-sm">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('dataclient.destroy', $client->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Hapus
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>

          {{-- pagination --}}
          <div class="mt-3">
            {{ $clients->links() }}
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
@endsection
