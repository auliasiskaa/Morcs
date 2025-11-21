@extends('layouts.main')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <style>
        /* Scroll khusus panel Notifikasi (kanan) */
        .notifications-scroll {
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* opsional: scrollbar tipis */
        .notifications-scroll::-webkit-scrollbar {
            width: 8px;
        }

        .notifications-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .notifications-scroll::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .15);
            border-radius: 8px;
        }

        .notifications-scroll:hover::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .30);
        }
    </style>

    <section class="section dashboard">
        <div class="row">

            {{-- === FILTER DATA KELUHAN (sebelah kiri judul, form di kanan) === --}}
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap">
                        <h5 class="mb-0">Filter Data Keluhan</h5>

                        <form method="GET" action="{{ route('dashboardadmin.dashboardadmin') }}"
                              class="d-flex align-items-end gap-2">
                            <div>
                                <label class="form-label mb-0 small">Jenis Filter</label>
                                <select name="filter_type" id="filterType" class="form-select">
                                    <option value="day" {{ ($filterType ?? '') == 'day' ? 'selected' : '' }}>Tanggal</option>
                                    <option value="month" {{ ($filterType ?? '') == 'month' ? 'selected' : '' }}>Bulan</option>
                                    <option value="year" {{ ($filterType ?? '') == 'year' ? 'selected' : '' }}>Tahun</option>
                                </select>
                            </div>

                            <div id="filterValueContainer">
                                {{-- Input akan diganti via JS --}}
                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- LEFT --}}
            <div class="col-lg-8">
                <div class="row">
                    {{-- === KARTU TOTAL KELUHAN DAN STATUS === --}}
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card sales-card position-relative">
                            <a class="stretched-link"
                               href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue]) }}"></a>
                            <div class="card-body">
                                <h5 class="card-title">Total Keluhan</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalMasalah }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card position-relative">
                            <a class="stretched-link"
                               href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue, 'status' => 'Belum selesai']) }}"></a>
                            <div class="card-body">
                                <h5 class="card-title">Keluhan Belum Selesai</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-x-circle"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $countBelumSelesai }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card proses-card position-relative">
                            <a class="stretched-link"
                               href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue, 'status' => 'Diproses']) }}"></a>
                            <div class="card-body">
                                <h5 class="card-title">Keluhan Diproses</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-repeat"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $countDiproses }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card position-relative" id="cardRevisi">
                            <a class="stretched-link"
                               href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue, 'status' => 'revisi']) }}"></a>
                            <div class="card-body">
                                <h5 class="card-title">Keluhan Revisi</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $countRevisi }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card position-relative">
                            <a class="stretched-link"
                               href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue, 'status' => 'Selesai']) }}"></a>
                            <div class="card-body">
                                <h5 class="card-title">Keluhan Selesai</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-clipboard2-check"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $countSelesai }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-xl-6">
                        <div class="card info-card customers-card position-relative">
                            <a class="stretched-link"
                               href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue, 'view' => 'customers']) }}"></a>
                            <div class="card-body">
                                <h5 class="card-title">Customers</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $totalUsers }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- RIGHT (Notifikasi) --}}
            <div class="col-lg-4">
                <div class="card h-100" id="notifCard">
                    <div class="d-flex justify-content-between align-items-start px-3 pt-3">
                        <h5 class="card-title mb-0 text-end">Notifikasi <span>| Hari ini</span></h5>
                    </div>
                    <div class="card-body pt-2 notifications-scroll" id="notifBody">
                        <div class="activity">
                            @foreach ($notifications as $notification)
                                <div class="activity-item d-flex">
                                    <div class="activite-label">{{ $notification->created_at->diffForHumans() }}</div>
                                    <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>
                                    <div class="activity-content">
                                        <a href="#"
                                           class="fw-bold text-dark">{{ $notification->data['message'] }}</a>
                                    </div>
                                </div>
                            @endforeach
                            @if ($notifications->isEmpty())
                                <div class="activity-item d-flex">
                                    <div class="activite-label">Tidak ada notifikasi baru</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL FULL WIDTH --}}
            <div class="col-lg-12 mt-4">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">
                        <h5 class="card-title">
                            @if ($view === 'customers')
                                Rekap Keluhan per Pelanggan
                                <a class="btn btn-sm btn-outline-secondary ms-2"
                                   href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue]) }}">Semua Keluhan</a>
                            @else
                                Data Keluhan Pelanggan
                                @if (request('status'))
                                    <span class="ms-2 badge bg-dark">Status: {{ request('status') }}</span>
                                    <a class="btn btn-sm btn-outline-secondary ms-2"
                                       href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue]) }}">Semua</a>
                                @endif
                                <a class="btn btn-sm btn-outline-primary ms-2"
                                   href="{{ route('dashboardadmin.dashboardadmin', ['filter_type' => $filterType, 'filter_value' => $filterValue, 'view' => 'customers']) }}">
                                    Lihat per Pelanggan
                                </a>
                            @endif
                        </h5>

                        @if ($view === 'customers')
                            <table class="table datatable table-hover table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Belum Selesai</th>
                                    <th>Diproses</th>
                                    <th>Revisi</th>
                                    <th>Selesai</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($byCustomers as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ optional($row->user)->name ?? '—' }}</td>
                                        <td><span class="badge bg-secondary">{{ $row->total }}</span></td>
                                        <td><span class="badge bg-danger">{{ $row->belum_selesai }}</span></td>
                                        <td><span class="badge bg-warning text-dark">{{ $row->diproses }}</span></td>
                                        <td><span class="badge bg-primary">{{ $row->revisi }}</span></td>
                                        <td><span class="badge bg-success">{{ $row->selesai }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        @else
                            <table class="table datatable table-hover table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Proyek</th>
                                    <th>Pelacak</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Deskripsi</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse ($masalah as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->project }}</td>
                                        <td>{{ $item->tracker }}</td>
                                        <td><span
                                                class="badge bg-info">{{ $item->submission_date ? $item->submission_date->format('d/m/Y') : '-' }}</span>
                                        </td>
                                        <td>
                                            @if ($item->start_date)
                                                <span
                                                    class="badge bg-success">{{ $item->start_date->format('d/m/Y') }}</span>
                                            @else
                                                <span class="badge bg-secondary">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->due_date)
                                                <span
                                                    class="badge bg-warning">{{ $item->due_date->format('d/m/Y') }}</span>
                                            @else
                                                <span class="badge bg-secondary">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td>{!! Str::limit(strip_tags($item->description), 100) !!}</td>
                                        <td>
                                                <span class="badge
                                                    {{ $item->status == 'Selesai'
                                                        ? 'bg-success'
                                                        : ($item->status == 'Diproses'
                                                            ? 'bg-warning'
                                                            : ($item->status == 'revisi'
                                                                ? 'bg-primary'
                                                                : 'bg-danger')) }}">
                                                    {{ $item->status }}
                                                </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data keluhan</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script>
        // Input dinamis filter (tanggal/bulan/tahun)
        function updateFilterInput() {
            const type = document.getElementById('filterType').value;
            const container = document.getElementById('filterValueContainer');
            let value = "{{ $filterValue ?? '' }}";
            let inputHtml = '';

            if (type === 'day') {
                inputHtml = `<input type="date" name="filter_value" class="form-control" value="${value}">`;
            } else if (type === 'month') {
                inputHtml = `<input type="month" name="filter_value" class="form-control" value="${value}">`;
            } else if (type === 'year') {
                inputHtml = `<input type="number" name="filter_value" class="form-control" min="2000" max="2100" placeholder="2025" value="${value}">`;
            }

            container.innerHTML = `<label class="form-label mb-0 small">Pilih</label>${inputHtml}`;
        }

        document.getElementById('filterType').addEventListener('change', updateFilterInput);
        window.addEventListener('load', updateFilterInput);
    </script>
@endsection
