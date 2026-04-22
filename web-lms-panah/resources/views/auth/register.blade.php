<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - LMS Panah</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
{!! \Biscolab\ReCaptcha\Facades\ReCaptcha::htmlScriptTagJsApi() !!}

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

/* FIX NO SCROLL SAMPING */
html, body {
    overflow-x: hidden;
}

body { 
    background-color: #f0f2f5;
    min-height: 100vh;
    display: flex;
    align-items: center;
    font-family: 'Plus Jakarta Sans', sans-serif;
    padding: 20px 0;
}

/* CONTAINER BIAR GAK KEPOTONG */
.container {
    max-width: 100%;
}

.card { 
    border: none;
    border-radius: 24px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

/* SECTION TITLE */
.section-title {
    font-size: 0.8rem;
    font-weight: 800;
    color: #0d6efd;
    margin-bottom: 10px;
    letter-spacing: 1px;
}

/* INPUT */
.form-control, .form-select {
    border-radius: 12px;
    padding: 12px 15px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    font-size: 0.95rem;
}

.form-control:focus, .form-select:focus {
    background-color: #fff;
    box-shadow: 0 0 0 0.25rem rgba(13,110,253,0.08);
}

/* BUTTON */
.btn-primary {
    border-radius: 12px;
    font-weight: 700;
    padding: 12px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13,110,253,0.3);
}

/* CAPTCHA CENTER */
.captcha-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 20px 0;
    width: 100%;
    overflow: hidden;
}

/* SCALE CAPTCHA BIAR GAK KELUAR LAYAR */
@media (max-width: 400px) {
    .g-recaptcha {
        transform: scale(0.85);
        transform-origin: center;
    }
}

@media (max-width: 350px) {
    .g-recaptcha {
        transform: scale(0.75);
    }
}

/* DIVIDER */
.divider {
    height: 1px;
    background-color: #e9ecef;
    margin: 25px 0;
}

/* RESPONSIVE FIX */
@media (max-width: 768px) {
    body {
        align-items: flex-start;
    }

    .card-body {
        padding: 1.5rem !important;
    }
}
</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-12 col-md-10 col-lg-8">

<div class="card">
<div class="card-body p-4 p-md-5">

<div class="text-center mb-4">
    <h3 class="fw-bold text-dark mb-1">SSP Archery Club</h3>
    <p class="text-muted small">Silakan buat akun baru</p>
</div>

@if ($errors->any())
<div class="alert alert-danger rounded-3 small">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-4">
<div class="section-title">DATA DIRI</div>

<div class="row">

<div class="col-12 mb-3">
<label class="small fw-bold text-secondary">Daftar Sebagai</label>
<select name="role" id="roleSelect" class="form-select" required>
<option value="atlet">Atlet</option>
<option value="pelatih">Pelatih</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Nama Lengkap</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div id="dataAtlet" class="row">
<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">NISN</label>
<input type="text" name="nisn" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Tingkatan</label>
<select name="level" class="form-select">
<option>Pemula</option>
<option>Menengah</option>
<option>Mahir</option>
</select>
</div>

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Tinggi Badan</label>
<input type="number" name="tinggi_badan" class="form-control">
</div>

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Berat Badan</label>
<input type="number" name="berat_badan" class="form-control">
</div>
</div>

<div id="dataPelatih" class="row" style="display:none;">
<div class="col-12 mb-3">
<label class="small fw-bold text-secondary">Nomor WhatsApp</label>
<input type="text" name="phone" class="form-control">
</div>
</div>

</div>
</div>

<div class="mb-3">
<div class="section-title">UPLOAD DOKUMEN</div>

<div id="fileAtlet">
<div class="mb-3">
<label class="small fw-bold text-secondary">Foto 3x4</label>
<input type="file" name="file_foto_3x4_atlet" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">Kartu Keluarga (KK)</label>
<input type="file" name="file_kk_atlet" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">Kartu Pelajar / KIA</label>
<input type="file" name="file_kartu_pelajar" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">Sertifikat Kejuaraan (Opsional)</label>
<input type="file" name="file_sertifikat_kejuaraan" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">Foto Kejuaraan</label>
<input type="file" name="file_foto_kejuaraan" class="form-control">
</div>
</div>

<div id="filePelatih" style="display:none;">
<div class="mb-3">
<label class="small fw-bold text-secondary">Foto 3x4</label>
<input type="file" name="file_foto_3x4_pelatih" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">KTP</label>
<input type="file" name="file_ktp" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">Kartu Keluarga (KK)</label>
<input type="file" name="file_kk_pelatih" class="form-control">
</div>

<div class="mb-3">
<label class="small fw-bold text-secondary">Sertifikat Pelatih</label>
<input type="file" name="file_sertifikat_pelatih" class="form-control">
</div>
</div>

</div>

<div class="row mt-3">

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Password</label>
<div class="input-group">
<input type="password" name="password" id="password" class="form-control border-end-0" required>
<button class="btn btn-light border border-start-0" type="button" onclick="togglePass('password','icon1')">
<i class="bi bi-eye-slash" id="icon1"></i>
</button>
</div>
</div>

<div class="col-md-6 mb-3">
<label class="small fw-bold text-secondary">Konfirmasi Password</label>
<div class="input-group">
<input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-end-0" required>
<button class="btn btn-light border border-start-0" type="button" onclick="togglePass('password_confirmation','icon2')">
<i class="bi bi-eye-slash" id="icon2"></i>
</button>
</div>
</div>

</div>

<div class="captcha-wrapper">
{!! \Biscolab\ReCaptcha\Facades\ReCaptcha::htmlFormSnippet() !!}
</div>

<button class="btn btn-primary w-100 shadow-sm">
<i class="bi bi-send me-2"></i>Daftar Sekarang
</button>

</form>

<div class="divider"></div>

<div class="text-center">
<p class="small text-muted mb-1">Sudah punya akun?</p>
<a href="{{ route('login') }}" class="fw-bold text-primary small">Login di sini</a>
</div>

</div>
</div>

<div class="text-center mt-4">
<a href="{{ url('/') }}" class="text-muted small text-decoration-none fw-bold">
<i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
</a>
</div>

</div>
</div>
</div>

<script>
const role = document.getElementById('roleSelect');
const dataAtlet = document.getElementById('dataAtlet');
const dataPelatih = document.getElementById('dataPelatih');
const fileAtlet = document.getElementById('fileAtlet');
const filePelatih = document.getElementById('filePelatih');

function toggleFields() {
    if(role.value === 'pelatih'){
        dataAtlet.style.display = 'none';
        dataPelatih.style.display = 'flex';
        fileAtlet.style.display = 'none';
        filePelatih.style.display = 'block';
    } else {
        dataAtlet.style.display = 'flex';
        dataPelatih.style.display = 'none';
        fileAtlet.style.display = 'block';
        filePelatih.style.display = 'none';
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

role.addEventListener('change', toggleFields);
window.addEventListener('load', toggleFields);
</script>

</body>
</html>