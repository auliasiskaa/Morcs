@extends('layouts.main')

@section('content')
    <div class="pagetitle">
        <h1>Profile</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboardadmin">Home</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <!-- Alert untuk pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Alert untuk pesan error -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Alert untuk error profile image -->
    @if($errors->has('profile_image'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first('profile_image') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                        <img src="{{ $user->getProfileImageUrl() }}" alt="Profile" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        <h2>{{ $user->name }}</h2>
                        <h3>{{ $user->isAdmin() ? 'Administrator' : 'User' }}</h3>
                        <div class="social-links mt-2">
                            <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">Overview</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit Profile</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button>
                            </li>
                        </ul>

                        <div class="tab-content pt-2">
                            <!-- Overview Tab -->
                            <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                <h5 class="card-title">Profile Details</h5>
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Username</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->name }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Email</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->email }}</div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3 col-md-4 label">Role</div>
                                    <div class="col-lg-9 col-md-8">{{ $user->isAdmin() ? 'Administrator' : 'User' }}</div>
                                </div>
                            </div>

                            <!-- Edit Profile Tab -->
                            <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                                <!-- Profile Edit Form -->
                                <form action="{{ route('profileadmin.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Profile Image Upload Section -->
                                    <div class="row mb-3">
                                        <label for="profileImage" class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                                        <div class="col-md-8 col-lg-9">
                                            <img src="{{ $user->getProfileImageUrl() }}" alt="Profile" style="width: 100px; height: 100px; object-fit: cover;" class="rounded">
                                            <div class="pt-2">
                                                <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('imageUpload').click()">
                                                    <i class="bi bi-upload"></i> Upload
                                                </button>
                                                @if($user->profile_image)
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteImage()">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="name" class="col-md-4 col-lg-3 col-form-label">Username</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name', $user->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email', $user->email) }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>

                                <!-- Hidden Image Upload Form -->
                                <form id="imageUploadForm" action="{{ route('profileadmin.image.update') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                                    @csrf
                                    <input type="file" id="imageUpload" name="profile_image" accept="image/*" onchange="uploadImage()">
                                </form>

                                <!-- Hidden Delete Image Form -->
                                <form id="deleteImageForm" action="{{ route('profileadmin.image.delete') }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>

                            <!-- Change Password Tab -->
                            <div class="tab-pane fade pt-3" id="profile-change-password">
                                <form action="{{ route('profileadmin.password.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row mb-3">
                                        <label for="current_password" class="col-md-4 col-lg-3 col-form-label">Password Saat Ini</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" required>
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="new_password" class="col-md-4 col-lg-3 col-form-label">Password Baru</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" required>
                                            @error('new_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="new_password_confirmation" class="col-md-4 col-lg-3 col-form-label">Konfirmasi Password Baru</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="new_password_confirmation" type="password" class="form-control" id="new_password_confirmation" required>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Ganti Password</button>
                                </div>
                            </form>
                        </div>

                    </div><!-- End Bordered Tabs -->
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
// Auto switch to edit tab if there are validation errors
@if($errors->has('name') || $errors->has('email') || $errors->has('profile_image'))
    var editTab = new bootstrap.Tab(document.querySelector('[data-bs-target="#profile-edit"]'));
    editTab.show();
@endif

// Auto switch to password tab if there are password validation errors
@if($errors->has('current_password') || $errors->has('new_password'))
    var passwordTab = new bootstrap.Tab(document.querySelector('[data-bs-target="#profile-change-password"]'));
    passwordTab.show();
@endif

// Konfirmasi sebelum submit form edit profile
const profileForm = document.querySelector('form[action="{{ route('profileadmin.update') }}"]');
if (profileForm) {
    profileForm.addEventListener('submit', function(e) {
        if (!confirm('Apakah Anda yakin ingin mengubah data profile?')) {
            e.preventDefault();
        }
    });
}

// Konfirmasi sebelum submit form change password
const passwordForm = document.querySelector('form[action="{{ route('profileadmin.password.update') }}"]');
if (passwordForm) {
    passwordForm.addEventListener('submit', function(e) {
        if (!confirm('Apakah Anda yakin ingin mengubah password?')) {
            e.preventDefault();
        }
    });
}
});

// Function untuk upload image
function uploadImage() {
const form = document.getElementById('imageUploadForm');
const fileInput = document.getElementById('imageUpload');

if (fileInput.files.length > 0) {
    if (confirm('Apakah Anda yakin ingin mengubah profile image?')) {
        form.submit();
    }
}
}

// Function untuk delete image
function deleteImage() {
if (confirm('Apakah Anda yakin ingin menghapus profile image?')) {
    document.getElementById('deleteImageForm').submit();
}
}
</script>
