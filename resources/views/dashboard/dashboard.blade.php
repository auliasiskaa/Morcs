@extends('layouts.app')

@section('content')
    <style>
        /* Scroll khusus panel Notifikasi (kanan) */
        .notifications-scroll {
            overflow-y: auto;
            overflow-x: hidden;
        }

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
            background: rgba(0, 0, 0, .3);
        }
    </style>

    <section class="section dashboard">
        <div class="row">

            <!-- Left side columns -->
            <div class="col-lg-8">
                <div class="row">

                    <!-- Filter Data -->
                    <div class="col-12 mb-3">
                        <div class="card">
                            <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap">

                                <!-- Judul -->
                                <h5 class="mb-0">Filter Data Keluhan</h5>

                                <!-- Form Filter -->
                                <form method="GET" action="{{ route('dashboard.dashboard') }}"
                                    class="d-flex align-items-end gap-2">
                                    <div>
                                        <label class="form-label mb-0 small">Jenis Filter</label>
                                        <select name="filter_type" id="filterType" class="form-select">
                                            <option value="day" {{ $filterType == 'day' ? 'selected' : '' }}>Tanggal
                                            </option>
                                            <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>Bulan
                                            </option>
                                            <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Tahun
                                            </option>
                                        </select>
                                    </div>

                                    <div id="filterValueContainer">
                                        {{-- Input akan diganti dengan JS sesuai filter --}}
                                    </div>

                                    <div>
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>

                    <!-- Total Keluhan -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card sales-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Keluhan</h5>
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
                    </div>

                    <!-- Keluhan Belum Selesai -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card">
                            <div class="card-body">
                                <h5 class="card-title">Belum Selesai</h5>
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
                    </div>

                    <!-- Keluhan Diproses -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card proses-card">
                            <div class="card-body">
                                <h5 class="card-title">Diproses</h5>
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
                    </div>

                    <!-- Keluhan Revisi -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card" id="cardRevisi">
                            <div class="card-body">
                                <h5 class="card-title">Revisi</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>{{ $masalah->where('status', 'revisi')->count() }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keluhan Selesai -->
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">Selesai</h5>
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
                    </div>

                </div>
            </div><!-- End Left side columns -->

            <!-- Right side columns -->
            <div class="col-lg-4">
                <div class="card h-100" id="notifCard">
                    <div class="d-flex justify-content-between align-items-start px-3 pt-3">
                        <h5 class="card-title mb-0 text-end">Notifikasi</h5>
                    </div>
                    <div class="card-body pt-2 notifications-scroll" id="notifBody">
                        <div class="activity">
                            @php
                                $notifications = auth()
                                    ->user()
                                    ->notifications()
                                    ->whereNull('read_at')
                                    ->orderBy('created_at', 'desc')
                                    ->take(20)
                                    ->get();
                            @endphp

                            @foreach ($notifications as $notification)
                                <div class="activity-item d-flex">
                                    <div class="activite-label">{{ $notification->created_at->diffForHumans() }}</div>
                                    <i class="bi bi-circle-fill activity-badge text-success align-self-start"></i>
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
            </div><!-- End Right side columns -->

            <!-- Full-width Table -->
            <div class="col-lg-12 mt-4">
                <div class="card recent-sales overflow-auto">
                    <div class="card-body">
                        <h5 class="card-title">Data Keluhan Pelanggan</h5>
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
                                        <td><span class="badge bg-info">
                                                {{ $item->submission_date ? $item->submission_date->format('d/m/Y') : '-' }}
                                            </span></td>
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
                                            <span
                                                class="badge 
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
                    </div>
                </div>
            </div><!-- End Table -->

        </div>
    </section>

    <script>
        function updateFilterInput() {
            const type = document.getElementById('filterType').value;
            const container = document.getElementById('filterValueContainer');
            let inputHtml = '';

            if (type === 'day') {
                inputHtml = `<input type="date" name="filter_value" class="form-control"
                    value="{{ $filterType == 'day' ? $filterValue : '' }}">`;
            } else if (type === 'month') {
                inputHtml = `<input type="month" name="filter_value" class="form-control"
                    value="{{ $filterType == 'month' ? $filterValue : '' }}">`;
            } else if (type === 'year') {
                inputHtml = `<input type="number" name="filter_value" class="form-control" min="2000" max="2100"
                    placeholder="2025" value="{{ $filterType == 'year' ? $filterValue : '' }}">`;
            }

            container.innerHTML = `<label class="form-label">Pilih</label>${inputHtml}`;
        }

        document.getElementById('filterType').addEventListener('change', updateFilterInput);
        window.addEventListener('load', updateFilterInput);
    </script>
@endsection
