<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Morcs</title>
    <link href="assets/css/main/app.css" rel="stylesheet">
    <link href="assets/css/pages/auth.css" rel="stylesheet">
    <link rel="shortcut icon" href="assets/img/logo2.png" type="image/x-icon">
    <link rel="shortcut icon" href="assets/img/logo2.png" type="image/png">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url('assets/img/bg2.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        #auth {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        #auth-left {
            width: 100%;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .auth-logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .auth-logo img {
            width: 100px;
            height: 100px;
        }

        .auth-title {
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .auth-subtitle {
            text-align: center;
            font-size: 0.95rem;
            color: #6c757d;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            height: 45px;
            font-size: 0.95rem;
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 6px;
        }

        .form-control-icon {
            position: absolute;
            left: 15px;
            top: 0;
            height: 50%;
            display: flex;
            align-items: center;
            /* center mengikuti teks */
            color: #6c757d;
            font-size: 1.1rem;
            /* sesuaikan ukuran */
        }

        .form-group.position-relative input {
            padding-left: 40px;
        }

        /* Ikon mata di dalam kolom password */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 40px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }

        .toggle-password:focus {
            outline: none;
        }

        .form-check-label {
            font-size: 0.9rem;
        }

        .btn {
            width: 100%;
            height: 50px;
            font-size: 1rem;
            border-radius: 6px;
        }

        .text-center {
            margin-top: 20px;
        }

        .text-center a {
            text-decoration: none;
            color: #007bff;
        }

        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div id="auth">
        <div id="auth-left">
            <div class="auth-logo">
                <a href="/"><img src="assets/img/logo3.jpg" alt="Logo"></a>
            </div>
            <h2 class="auth-title">Log in</h2>
            <p class="auth-subtitle">Masukkan Email & Password Untuk Login</p>

            <form method="post" action="{{ route('login') }}">
                @csrf
                @if (session()->has('loginError'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('loginError') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="form-group position-relative has-icon-left">
                    <input type="text" id="email" name="email"
                        class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group position-relative password-wrapper">
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <button type="button" class="toggle-password" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check form-check-lg d-flex align-items-center">
                    <input class="form-check-input me-2" type="checkbox" value="" id="flexCheckDefault">
                    <label class="form-check-label text-gray-600" for="flexCheckDefault">
                        Ingatkan saya
                    </label>
                </div>

                <button class="btn btn-primary btn-lg shadow-lg mt-4">Log in</button>
            </form>

            <div class="text-center">
                {{-- <p class="text-gray-600">Belum mempunyai akun? <a href="{{ route('register') }}" class="font-bold">Buat Akun</a></p> --}}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');
            toggle.addEventListener('click', function() {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            });
        });
    </script>
</body>

</html>
