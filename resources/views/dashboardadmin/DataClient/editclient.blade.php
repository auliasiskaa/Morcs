@extends('layouts.main')

@section('content')
    <style>
        /* Ikon mata di dalam input */
        .password-wrapper { position: relative; }
        .password-wrapper input.form-control { padding-right: 42px; }
        .password-wrapper .toggle-password {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: transparent; border: 0; padding: 0; line-height: 1;
            color: #6c757d; cursor: pointer;
        }
        .password-wrapper .toggle-password:focus { outline: none; box-shadow: none; }
    </style>

    @php
        // Fallback bila data lama masih pakai 'status' (swasta|negeri|klinik|puskesmas)
        $facilityFromLegacy = in_array($client->status, ['swasta','negeri']) ? 'rumah_sakit' : ($client->status ?? null);
        $hospitalFromLegacy = in_array($client->status, ['swasta','negeri']) ? $client->status : null;

        // Nilai default form (prioritas: old() -> kolom baru -> fallback 'status')
        $currentFacility = old('facility_type', $client->facility_type ?? $facilityFromLegacy);
        $currentHospital = old('hospital_type', $client->hospital_type ?? $hospitalFromLegacy);
    @endphp

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="pagetitle">
                    <h1>Edit Akun Client</h1>
                    <nav>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboardadmin.dashboardadmin') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('dataclient.index') }}">Data Client</a></li>
                            <li class="breadcrumb-item active">Edit Akun</li>
                        </ol>
                    </nav>
                </div>

                <div class="card">
                    <div class="card-body pt-4">

                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                        @endif

                        {{-- Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('dataclient.update', $client->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Nama --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="{{ old('name', $client->name) }}" required>
                            </div>

                            {{-- Email --}}
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="{{ old('email', $client->email) }}" required>
                            </div>

                            {{-- Jenis Fasilitas (menggantikan dropdown "Status" lama) --}}
                            <div class="mb-3">
                                <label for="facility_type" class="form-label">Jenis Fasilitas</label>
                                <select class="form-select @error('facility_type') is-invalid @enderror"
                                        id="facility_type" name="facility_type" required>
                                    <option value="">-- Pilih Jenis Fasilitas --</option>
                                    <option value="rumah_sakit" {{ $currentFacility === 'rumah_sakit' ? 'selected' : '' }}>Rumah Sakit</option>
                                    <option value="klinik"      {{ $currentFacility === 'klinik' ? 'selected' : '' }}>Klinik</option>
                                    <option value="puskesmas"   {{ $currentFacility === 'puskesmas' ? 'selected' : '' }}>Puskesmas</option>
                                </select>
                                @error('facility_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Kategori Rumah Sakit (muncul hanya jika facility_type = rumah_sakit) --}}
                            <div class="mb-3" id="hospital_type_group" style="display:none;">
                                <label for="hospital_type" class="form-label">Kategori Rumah Sakit</label>
                                <select class="form-select @error('hospital_type') is-invalid @enderror"
                                        id="hospital_type" name="hospital_type">
                                    <option value="">-- Pilih Kategori RS --</option>
                                    <option value="swasta"        {{ $currentHospital === 'swasta' ? 'selected' : '' }}>Rumah Sakit Swasta</option>
                                    <option value="negeri"        {{ $currentHospital === 'negeri' ? 'selected' : '' }}>Rumah Sakit Negeri</option>
                                    <option value="bumn"          {{ $currentHospital === 'bumn' ? 'selected' : '' }}>Rumah Sakit BUMN</option>
                                    <option value="internasional" {{ $currentHospital === 'internasional' ? 'selected' : '' }}>Rumah Sakit Internasional</option>
                                </select>
                                <div class="form-text">Wajib diisi jika memilih "Rumah Sakit".</div>
                                @error('hospital_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Password (opsional) --}}
                            <div class="mb-3 password-wrapper">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="********">
                                <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan/sembunyikan password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <small class="text-muted d-block mt-1">Lewati jika tidak ingin mengganti password.</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('dataclient.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password
            const input = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');
            toggle.addEventListener('click', function() {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            });

            // Toggle kategori RS
            const facility = document.getElementById('facility_type');
            const groupRS  = document.getElementById('hospital_type_group');
            const rs       = document.getElementById('hospital_type');

            function toggleRS() {
                const isRS = facility.value === 'rumah_sakit';
                groupRS.style.display = isRS ? '' : 'none';
                rs.required = isRS;
                if (!isRS) rs.value = '';
            }
            facility.addEventListener('change', toggleRS);
            toggleRS(); // inisialisasi saat halaman dimuat
        });
    </script>
@endsection
