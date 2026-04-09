<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LMS Panah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f0f2f5; height: 100vh; display: flex; align-items: center; font-family: 'Inter', -apple-system, sans-serif; }
        .card { border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.08); }
        .btn-primary { border-radius: 10px; padding: 12px; font-weight: 600; transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3); }
        .form-control { border-radius: 10px; padding: 12px 15px; background-color: #f8f9fa; border: 1px solid #e9ecef; }
        .form-control:focus { background-color: #fff; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
        .login-header { margin-bottom: 30px; }
        .divider { height: 1px; background-color: #e9ecef; margin: 25px 0; position: relative; }
        .register-link { text-decoration: none; font-weight: 600; transition: color 0.2s; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 p-lg-5">
                    <div class="login-header text-center">
                        <div class="mb-3"><i class="bi bi-target text-primary" style="font-size: 3rem;"></i></div>
                        <h3 class="fw-bold text-dark mb-1">LMS PANAH</h3>
                        <p class="text-muted small">Silakan masuk ke akun Anda</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger d-flex align-items-center border-0 small" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0" required placeholder="nama@email.com" value="{{ old('email') }}">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-start-0" required placeholder="••••••••">
                                <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePassword('password', 'toggleIcon')">
                                    <i class="bi bi-eye-slash" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <script>
                            function togglePassword(inputId, iconId) {
                                const passwordInput = document.getElementById(inputId);
                                const toggleIcon = document.getElementById(iconId);
                                if (passwordInput.type === "password") {
                                    passwordInput.type = "text";
                                    toggleIcon.classList.replace("bi-eye-slash", "bi-eye");
                                } else {
                                    passwordInput.type = "password";
                                    toggleIcon.classList.replace("bi-eye", "bi-eye-slash");
                                }
                            }
                        </script>

                        <button type="submit" class="btn btn-primary w-100 shadow-sm mb-3">Masuk Sekarang</button>
                    </form>

                    <div class="divider"></div>
                    <div class="text-center">
                        <p class="small text-muted mb-0">Belum punya akun?</p>
                        <a href="{{ route('register') }}" class="register-link text-primary small">Daftar sebagai Atlet atau Pelatih</a>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a href="{{ url('/') }}" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>