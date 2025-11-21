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
            <li class="breadcrumb-item"><a href="{{ route('dataclient.index') }}">Data Client</a></li>
            <li class="breadcrumb-item active">Tambah Akun</li>
          </ol>
        </nav>
      </div>

      <div class="card">
        <div class="card-body pt-4">

          @if (session('success'))
            <div class="alert alert-success" role="alert">
              {{ session('success') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('dataclient.store') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
            </div>

            {{-- Tingkat 1: Jenis Fasilitas --}}
            <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="facility_type" id="facility_type" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option value="rumah_sakit" {{ old('facility_type')==='rumah_sakit' ? 'selected' : '' }}>Rumah Sakit</option>
                <option value="klinik"      {{ old('facility_type')==='klinik' ? 'selected' : '' }}>Klinik</option>
                <option value="puskesmas"   {{ old('facility_type')==='puskesmas' ? 'selected' : '' }}>Puskesmas</option>
              </select>
            </div>

            {{-- Tingkat 2: Kategori RS (muncul jika facility_type = rumah_sakit) --}}
            <div class="mb-3" id="hospital_type_group" style="display:none;">
              <label class="form-label">Kategori Rumah Sakit</label>
              <select name="hospital_type" id="hospital_type" class="form-select">
                <option value="">-- Pilih Kategori RS --</option>
                <option value="swasta"        {{ old('hospital_type')==='swasta' ? 'selected' : '' }}>Rumah Sakit Swasta</option>
                <option value="negeri"        {{ old('hospital_type')==='negeri' ? 'selected' : '' }}>Rumah Sakit Negeri</option>
                <option value="bumn"          {{ old('hospital_type')==='bumn' ? 'selected' : '' }}>Rumah Sakit BUMN</option>
                <option value="internasional" {{ old('hospital_type')==='internasional' ? 'selected' : '' }}>Rumah Sakit Internasional</option>
              </select>
              <div class="form-text">Wajib diisi jika memilih "Rumah Sakit".</div>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" class="form-control" name="password" required>
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Tambah</button>
              <a href="{{ route('dataclient.index') }}" class="btn btn-danger">Batal</a>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- JS sederhana untuk toggle dropdown RS --}}
<script>
  (function(){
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
    // panggil saat load untuk handle old() value
    toggleRS();
  })();
</script>
@endsection
