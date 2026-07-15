<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Admin</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .login-header {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        /* Animasi Input Form */
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            box-shadow: none;
        }
        .form-control:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
            transform: translateY(-2px);
        }
        .form-label {
            font-weight: 500;
            color: #495057;
            transition: color 0.3s ease;
        }
        .form-control:focus + .form-label, 
        .form-group:focus-within .form-label {
            color: #1cc88a;
        }
        
        /* Input Group Password */
        .input-group-text {
            background-color: transparent;
            border: 2px solid #e9ecef;
            border-left: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 0 8px 8px 0;
            color: #6c757d;
        }
        .form-control.password-input {
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        .form-control.password-input:focus {
            box-shadow: none;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
            border-radius: 8px;
            transform: translateY(-2px);
        }
        .input-group:focus-within .form-control.password-input,
        .input-group:focus-within .input-group-text {
            border-color: #1cc88a;
        }
        .input-group:focus-within .input-group-text {
            color: #1cc88a;
        }
        
        /* Button */
        .btn-success {
            background-color: #1cc88a;
            border-color: #1cc88a;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-success:hover {
            background-color: #13855c;
            border-color: #13855c;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(28, 200, 138, 0.4);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <div class="login-header">
                <h4><i class="fas fa-user-shield mb-2" style="font-size: 2rem;"></i><br>Registrasi Admin</h4>
                <p class="mb-0 text-white-50">Sistem Informasi Sekolah</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <form id="registerForm" method="POST" action="{{ route('register.admin') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ old('email') }}" required placeholder="Masukkan alamat email">
                    </div>

                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control password-input" id="password" name="password" required placeholder="Minimal 6 karakter">
                            <span class="input-group-text toggle-password" data-target="password">
                                <i class="far fa-eye"></i>
                            </span>
                        </div>
                    </div>
                    
                    <div class="form-group mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control password-input" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
                            <span class="input-group-text toggle-password" data-target="password_confirmation">
                                <i class="far fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-success w-100 mt-2">
                        <span id="btnText"><i class="fas fa-user-plus me-2"></i> Daftar Admin Baru</span>
                        <span id="btnLoading" class="d-none">
                            <i class="fas fa-spinner fa-spin me-2"></i> Memproses...
                        </span>
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <p class="mb-0 text-muted">
                        <small>Sudah punya akun admin? <a href="{{ route('login.admin') }}" class="text-success text-decoration-none fw-bold">Login di sini</a></small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script Interaktif -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logika Toggle Password
            const toggleButtons = document.querySelectorAll('.toggle-password');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            // Logika Form Loading
            const registerForm = document.getElementById('registerForm');
            if (registerForm) {
                registerForm.addEventListener('submit', function() {
                    const submitBtn = document.getElementById('submitBtn');
                    const btnText = document.getElementById('btnText');
                    const btnLoading = document.getElementById('btnLoading');
                    
                    submitBtn.disabled = true;
                    btnText.classList.add('d-none');
                    btnLoading.classList.remove('d-none');
                });
            }

            // Handle Validasi Error Popup
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Pendaftaran Gagal!',
                    html: `
                        <ul class="text-start mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonText: 'Coba Lagi',
                    confirmButtonColor: '#dc3545'
                });
            @endif

            // Handle Sukses Popup
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'Oke, Login Sekarang',
                    confirmButtonColor: '#1cc88a',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('login.admin') }}";
                    }
                });
            @endif
        });
    </script>
</body>
</html>
