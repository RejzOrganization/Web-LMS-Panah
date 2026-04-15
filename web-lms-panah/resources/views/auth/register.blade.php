<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LMS Panah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    {{-- Tambahkan script reCAPTCHA --}}
    {!! \Biscolab\ReCaptcha\Facades\ReCaptcha::htmlScriptTagJsApi() !!}
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        body { 
            background-color: #f8f9fa; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden; /* Kunci layar agar tidak bisa geser kanan-kiri */
        }

        .card { 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .extra-small { font-size: 0.75rem; }

        /* --- PERBAIKAN CAPTCHA RESPONSIVE --- */
        .captcha-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin: 20px 0;
            overflow: hidden;
        }

        /* Trik Scaling Captcha agar tidak meluap di HP */
        @media (max-width: 350px) {
            .g-recaptcha {
                transform: scale(0.78);
                -webkit-transform: scale(0.78);
                transform-origin: center center;
            }
        }

        @media (min-width: 351px) and (max-width: 400px) {
            .g-recaptcha {
                transform: scale(0.85);
                -webkit-transform: scale(0.85);
                transform-origin: center center;
            }
        }

        /* --- OPTIMASI TABLET & HP --- */
        @media (max-width: 767.98px) {
            .container {
                padding-left: 10px; /* Padding minimal agar tidak mepet tapi tetap luas */
                padding-right: 10px;
            }
            .card-body {
                padding: 1.5rem 1rem !important; /* Padding dalam card lebih kecil di HP */
            }
        }

        @media (min-width: 768px) and (max-width: 991.98px) {
            .col-md-7 {
                width: 85%; /* Di tablet jangan terlalu sempit (col-7 aslinya 58%) */
            }
        }

        .btn-primary {
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
        }

        .form-control, .form-select {
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container py-4 py-md-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-7 col-lg-6">
                <div class="card shadow border-0">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="text-center fw-bold text-primary mb-4">Pendaftaran Akun Baru</h3>
                        
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                                <ul class="mb-0 small fw-bold">
                                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Daftar Sebagai</label>
                                    <select name="role" id="roleSelect" class="form-select form-select-lg border-primary fw-bold" required>
                                        <option value="atlet" {{ old('role') == 'atlet' ? 'selected' : '' }}>Atlet (Murid)</option>
                                        <option value="pelatih" {{ old('role') == 'pelatih' ? 'selected' : '' }}>Pelatih (Guru)</option>
                                    </select>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Nama Anda">
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-muted">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="email@contoh.com">
                                </div>

                                <div id="fieldPelatih" class="col-12 mb-3" style="display: none;">
                                    <label class="form-label small fw-bold text-muted">Nomor WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0812...">
                                </div>

                                <div id="fieldAtlet" class="col-12 p-0 m-0">
                                    <div class="row p-0 m-0">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label class="form-label small fw-bold text-muted">NISN</label>
                                            <input type="text" name="nisn" id="nisn_input" class="form-control" 
                                                placeholder="10 Digit Angka" maxlength="10" value="{{ old('nisn') }}">
                                            <small id="nisn_error" class="text-danger extra-small" style="display:none;">Harus 10 digit angka!</small>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label class="form-label small fw-bold text-muted">Tingkatan</label>
                                            <select name="level" class="form-select">
                                                <option value="Pemula">Pemula</option>
                                                <option value="Menengah">Menengah</option>
                                                <option value="Mahir">Mahir</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label small fw-bold text-muted">Berkas Pendukung (PDF/Gambar)</label>
                                    <input type="file" name="document" class="form-control" accept="application/pdf,image/*" required>
                                    <small class="text-muted extra-small">KTP/Kartu Pelajar. Maksimal 10MB.</small>
                                </div>

                                <div class="col-12 col-md-6 mb-3">
                                    <label class="form-label small fw-bold text-muted">Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control border-end-0" required>
                                        <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePass('password', 'toggleIcon1')">
                                            <i class="bi bi-eye-slash" id="toggleIcon1"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mb-4">
                                    <label class="form-label small fw-bold text-muted">Konfirmasi</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-end-0" required>
                                        <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePass('password_confirmation', 'toggleIcon2')">
                                            <i class="bi bi-eye-slash" id="toggleIcon2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- BOX CAPTCHA DENGAN WRAPPER --}}
                            <div class="captcha-wrapper">
                                {!! \Biscolab\ReCaptcha\Facades\ReCaptcha::htmlFormSnippet() !!}
                            </div>

                            <button type="submit" class="btn btn-primary w-100 shadow-sm py-3 mt-2">
                                <i class="bi bi-send-fill me-2"></i>Kirim Data Pendaftaran
                            </button>
                            
                            <p class="text-center mt-3 text-muted small">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Login</a></p>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-4 mb-5">
                    <a href="{{ url('/') }}" class="text-muted small text-decoration-none fw-bold"><i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('roleSelect');
        const fieldPelatih = document.getElementById('fieldPelatih');
        const fieldAtlet = document.getElementById('fieldAtlet');
        const nisnInput = document.getElementById('nisn_input');

        function toggleFields() {
            if (roleSelect.value === 'pelatih') {
                fieldPelatih.style.display = 'block';
                fieldAtlet.style.display = 'none';
            } else {
                fieldPelatih.style.display = 'none';
                fieldAtlet.style.display = 'flex';
            }
        }

        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            } else {
                input.type = "password";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            }
        }

        if(nisnInput) {
            nisnInput.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                const errorHint = document.getElementById('nisn_error');
                errorHint.style.display = (this.value.length > 0 && this.value.length < 10) ? 'block' : 'none';
            });
        }

        roleSelect.addEventListener('change', toggleFields);
        window.addEventListener('load', toggleFields);
    </script>
</body>
</html>