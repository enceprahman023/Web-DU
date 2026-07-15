<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin</title>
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
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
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
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            transform: translateY(-2px);
        }
        .form-label {
            font-weight: 500;
            color: #495057;
            transition: color 0.3s ease;
        }
        .form-control:focus + .form-label, 
        .form-group:focus-within .form-label {
            color: #4e73df;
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
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            border-radius: 8px;
            transform: translateY(-2px);
        }
        .input-group:focus-within .form-control.password-input,
        .input-group:focus-within .input-group-text {
            border-color: #4e73df;
        }
        .input-group:focus-within .input-group-text {
            color: #4e73df;
        }
        
        /* Button */
        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #224abe;
            border-color: #224abe;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <div class="login-header">
                <h4><i class="fas fa-school mb-2" style="font-size: 2rem;"></i><br>Admin Login</h4>
                <p class="mb-0 text-white-50">Sistem Informasi Sekolah</p>
            </div>
            <div class="card-body p-4 p-md-5">
                <form id="loginForm" method="POST" action="{{ route('login.admin') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ old('email') }}" required autofocus placeholder="Masukkan email admin">
                    </div>

                    <div class="form-group mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control password-input" id="password" name="password" required placeholder="Masukkan password">
                            <span class="input-group-text toggle-password" data-target="password">
                                <i class="far fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-primary w-100 mt-2">
                        <span id="btnText"><i class="fas fa-sign-in-alt me-2"></i> Login Dashboard</span>
                        <span id="btnLoading" class="d-none">
                            <i class="fas fa-spinner fa-spin me-2"></i> Memproses...
                        </span>
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <p class="mb-0 text-muted">
                        <small>Belum punya akun admin? <a href="{{ route('register.admin') }}" class="text-primary text-decoration-none fw-bold">Daftar di sini</a></small>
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
            const loginForm = document.getElementById('loginForm');
            if (loginForm) {
                loginForm.addEventListener('submit', function() {
                    const submitBtn = document.getElementById('submitBtn');
                    const btnText = document.getElementById('btnText');
                    const btnLoading = document.getElementById('btnLoading');
                    
                    submitBtn.disabled = true;
                    btnText.classList.add('d-none');
                    btnLoading.classList.remove('d-none');
                });
            }

            // Handle Validasi Error Popup (Login Gagal)
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal!',
                    html: `
                        <ul class="text-start mb-0" style="list-style-type:none; padding-left:0;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonText: 'Coba Lagi',
                    confirmButtonColor: '#dc3545'
                });
            @endif
        });
    </script>
</body>
</html>