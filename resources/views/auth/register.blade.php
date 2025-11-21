<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Morcs</title>
    <link href="assets/css/main/app.css" rel="stylesheet">
    <link href="assets/css/pages/auth.css" rel="stylesheet">
    <link rel="shortcut icon" href="assets/img/logo2.png" type="image/x-icon">
    <link rel="shortcut icon" href="assets/img/logo2.png" type="image/png">
    <!-- Bootstrap Icons (untuk ikon mata & ikon field) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #e0e0e0;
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
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .auth-logo img {
            display: block;
            margin: 0 auto 50px;
            width: 100px;
            height: auto;
        }

        .auth-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .auth-subtitle {
            text-align: center;
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            position: relative;
            /* penting untuk ikon kiri & kanan */
        }

        .form-control {
            width: 100%;
            height: 42px;
            font-size: 1rem;
            padding: 0 15px 0 40px;
            /* ruang untuk ikon kiri */
            border: 1px solid #ced4da;
            border-radius: 5px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #007bff;
            outline: none;
        }

        /* Ikon kiri: sejajar dengan teks (bukan top box) */
        .form-control-icon {
            position: absolute;
            left: 12px;
            top: 0;
            height: 50%;
            display: flex;
            align-items: center;
            /* center mengikuti teks */
            color: #6c757d;
            pointer-events: none;
            /* biar klik fokus ke input */
        }

        /* Khusus field password: ikon mata di dalam kolom (kanan) */
        .password-wrapper .form-control {
            padding-right: 42px;
            /* ruang untuk ikon mata kanan */
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
            /* sejajar dengan teks */
            background: transparent;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }

        .toggle-password:focus {
            outline: none;
        }

        .btn {
            width: 100%;
            height: 45px;
            font-size: 1rem;
            font-weight: bold;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .text-center {
            margin-top: 20px;
        }

        .text-center a {
            color: #007bff;
            text-decoration: none;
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
                <a href="index.html"><img src="assets/img/logo3.jpg" alt="Logo"></a>
            </div>
            <h1 class="auth-title">Buat Akun</h1>
            <p class="auth-subtitle">Masukkan email, username, dan password</p>

            <form method="post" action="{{ route('register.store') }}">
                @csrf

                <div class="form-group">
                    <input type="text" id="name" name="name"
                        class="form-control @error('name') is-invalid @enderror" placeholder="Username">
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="text" id="email" name="email"
                        class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                    <div class="form-control-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group password-wrapper">
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <button type="button" class="toggle-password" id="togglePassword"
                        aria-label="Tampilkan/sembunyikan password">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn mt-3">Buat Akun</button>
            </form>

            <div class="text-center">
                <p class="text-gray-600">Sudah Mempunyai Akun?
                    <a href="{{ route('login') }}" class="font-bold">Log in</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggle show/hide password
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('password');
            const toggle = document.getElementById('togglePassword');

            toggle.addEventListener('click', function() {
                const hidden = input.type === 'password';
                input.type = hidden ? 'text' : 'password';

                const icon = this.querySelector('i');
                icon.classList.toggle('bi-eye', !hidden);
                icon.classList.toggle('bi-eye-slash', hidden);
            });
        });
    </script>
</body>

</html>
