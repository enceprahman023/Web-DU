<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin - Ponpes Darul Ulum</title>
    <link rel="icon" href="{{ asset('assets/img/logodu.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --du-green: #14532d;
            --du-green-dark: #0f3f22;
            --du-gold: #ca8a04;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --page-bg: #f1f5f9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--page-bg);
            color: var(--slate-900);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .auth-shell {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border: 1px solid var(--slate-200);
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
            overflow: hidden;
            display: grid;
            grid-template-columns: 340px 1fr;
        }

        /* Panel Identitas Sekolah (Kiri) */
        .auth-brand {
            background-color: var(--du-green-dark);
            color: #ffffff;
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 3px solid var(--du-gold);
        }

        .brand-top-row {
            text-align: center;
            margin: auto 0;
        }

        .brand-logo-wrap {
            width: 88px;
            height: 88px;
            background: #ffffff;
            border-radius: 16px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
            margin: 0 auto 22px auto;
        }

        .brand-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #fde047;
            margin-bottom: 8px;
        }

        .brand-title {
            font-size: 1.32rem;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 12px;
            color: #ffffff;
        }

        .brand-desc {
            font-size: 0.86rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.78);
            max-width: 260px;
            margin: 0 auto;
        }

        .brand-footer {
            padding-top: 20px;
            margin-top: 28px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
            text-align: center;
        }

        .brand-footer a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s;
        }

        .brand-footer a:hover {
            opacity: 0.85;
            text-decoration: underline;
        }

        /* Panel Form (Kanan) */
        .auth-form-pane {
            padding: 38px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-heading {
            margin-bottom: 24px;
        }

        .auth-heading h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--slate-900);
            margin: 0 0 6px 0;
        }

        .auth-heading p {
            font-size: 0.875rem;
            color: var(--slate-500);
            margin: 0;
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 6px;
        }

        .field-box {
            display: flex;
            align-items: center;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            transition: border-color 0.2s, box-shadow 0.2s;
            overflow: hidden;
        }

        .field-box:focus-within {
            border-color: var(--du-green);
            box-shadow: 0 0 0 3px rgba(20, 83, 45, 0.12);
        }

        .field-box .form-control {
            border: none;
            box-shadow: none !important;
            padding: 10px 14px;
            font-size: 0.92rem;
            color: var(--slate-900);
            background-color: transparent;
            flex: 1;
        }

        .field-box .form-control::placeholder {
            color: #94a3b8;
        }

        /* Mencegah background biru autofill browser merusak tampilan input */
        .field-box input:-webkit-autofill,
        .field-box input:-webkit-autofill:hover,
        .field-box input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: var(--slate-900) !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .toggle-password {
            border: none;
            background: transparent;
            color: var(--slate-500);
            padding: 0 12px;
            height: 100%;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--du-green);
        }

        .btn-submit-admin {
            background-color: var(--du-green);
            border: 1px solid var(--du-green);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.94rem;
            padding: 11px 18px;
            border-radius: 8px;
            width: 100%;
            transition: background-color 0.2s, transform 0.15s;
        }

        .btn-submit-admin:hover,
        .btn-submit-admin:focus {
            background-color: var(--du-green-dark);
            border-color: var(--du-green-dark);
            color: #ffffff;
        }

        .btn-submit-admin:active {
            transform: translateY(1px);
        }

        .btn-submit-admin:disabled {
            opacity: 0.75;
            cursor: not-allowed;
        }

        .auth-switch {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--slate-200);
            text-align: center;
            font-size: 0.875rem;
            color: var(--slate-500);
        }

        .auth-switch a {
            color: var(--du-green);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-switch a:hover {
            text-decoration: underline;
        }

        @media (max-width: 767.98px) {
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .auth-brand {
                padding: 24px;
                border-right: none;
                border-bottom: 3px solid var(--du-gold);
            }

            .brand-top-row {
                display: flex;
                align-items: center;
                gap: 16px;
                text-align: left;
                margin: 0;
            }

            .brand-logo-wrap {
                width: 60px;
                height: 60px;
                margin: 0;
                border-radius: 12px;
                flex-shrink: 0;
            }

            .brand-desc,
            .brand-footer {
                display: none;
            }

            .brand-title {
                font-size: 1.1rem;
                margin-bottom: 0;
            }

            .auth-form-pane {
                padding: 28px 24px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-shell">
        <aside class="auth-brand">
            <div class="brand-top-row">
                <div class="brand-logo-wrap">
                    <img src="{{ asset('assets/img/logodu.png') }}" alt="Logo Ponpes Darul Ulum">
                </div>
                <div>
                    <div class="brand-label">Portal Administrator</div>
                    <h2 class="brand-title">Pondok Pesantren<br>Darul Ulum</h2>
                    <p class="brand-desc">Daftarkan akun administrator baru untuk mengelola berita, konten website, dan data PPDB.</p>
                </div>
            </div>

            <div class="brand-footer">
                <a href="{{ url('/') }}">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda Website</span>
                </a>
            </div>
        </aside>

        <main class="auth-form-pane">
            <div class="auth-heading">
                <h1>Registrasi Admin</h1>
                <p>Lengkapi data berikut untuk membuat akun administrator baru.</p>
            </div>

            <form id="registerForm" method="POST" action="{{ route('register.admin') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <div class="field-box">
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="field-box">
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email') }}" required placeholder="nama@darululum.sch.id">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <div class="field-box">
                            <input type="password" class="form-control" id="password" name="password"
                                required placeholder="Minimal 6 karakter">
                            <button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="field-box">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                required placeholder="Ulangi password">
                            <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Tampilkan konfirmasi password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="btn btn-submit-admin">
                    <span id="btnText"><i class="fas fa-user-plus me-2"></i>Daftar Admin Baru</span>
                    <span id="btnLoading" class="d-none">
                        <i class="fas fa-spinner fa-spin me-2"></i>Memproses...
                    </span>
                </button>
            </form>

            <div class="auth-switch">
                Sudah punya akun admin? <a href="{{ route('login.admin') }}">Login di sini</a>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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

            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonText: 'Oke, Login Sekarang',
                confirmButtonColor: '#14532d',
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