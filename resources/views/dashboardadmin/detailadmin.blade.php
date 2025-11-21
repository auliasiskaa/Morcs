@extends('layouts.main')

@section('content')

  <div class="pagetitle">
    <h1>Detail Keluhan</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
        <li class="breadcrumb-item active">Detail Keluhan</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="container">
    <div class="card">
      <div class="card-body pt-4">

        <form action="{{ route('admin.masalah.update', $masalah->id) }}" method="POST">
          @csrf
          @method('PUT')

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

        <!-- SUBMISSION DATE (Read Only) -->
        <div class="mb-3">
          <label class="form-label">Tanggal Pengajuan</label>
          <div class="form-control bg-light">
              {{ $masalah->submission_date ? $masalah->submission_date->format('d/m/Y') : '-' }}
          </div>
      </div>

        
        <!-- START DATE (Editable by Admin) -->
        <div class="mb-3">
          <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
          <input type="date" 
       class="form-control @error('start_date') is-invalid @enderror" 
       name="start_date" 
       id="start_date"
       value="{{ old('start_date', $masalah->start_date?->format('Y-m-d')) }}"
       @if($masalah->start_date) readonly @endif
       @if(!$masalah->start_date) min="{{ date('Y-m-d') }}" @endif
       required>

          @error('start_date')
              <div class="invalid-feedback">{{ $message }}</div>
          @enderror
      </div>
      <!-- DUE DATE (Editable by Admin) -->
      <div class="mb-3">
          <label for="due_date" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
          <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                 name="due_date" id="due_date" 
                 value="{{ old('due_date', $masalah->due_date?->format('Y-m-d')) }}" required min="{{ date('Y-m-d') }}">
          @error('due_date')
              <div class="invalid-feedback">{{ $message }}</div>
          @enderror
      </div>

      <!-- STATUS -->
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" name="status" id="status">
                <option value="Belum selesai" {{ $masalah->status == 'Belum selesai' ? 'selected' : '' }}>
                    Belum selesai
                </option>
                <option value="Diproses" {{ $masalah->status == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>
                <option value="revisi" {{ $masalah->status == 'revisi' ? 'selected' : '' }}>
                    Revisi
                </option>
                <option value="Selesai" {{ $masalah->status == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>
        </div>


        {{-- DESCRIPTION --}}
        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <div class="border rounded p-3 bg-white">
            {!! $masalah->description !!}
          </div>
        </div>

        {{-- IMAGES --}}
        @if(!empty($masalah->images))
          <div class="mb-3">
            <label class="form-label">Gambar Terkait</label>
            <div class="d-flex flex-wrap gap-3">
              @foreach($masalah->images as $image)
                <div class="border rounded" style="max-width: 200px;">
                  <img src="{{ asset('storage/' . $image) }}" alt="Gambar" class="img-fluid rounded">
                </div>
              @endforeach
            </div>
          </div>
        @endif

        <!-- BUTTONS -->
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-primary">
              <i class="bi bi-save"></i> Simpan Perubahan
          </button>
          <a href="{{ route('projekadmin.index') }}" class="btn btn-secondary">
              <i class="bi bi-arrow-left"></i> Kembali
          </a>
      </div>
    </form>

      </div>
    </div>
  </div>
@endsection