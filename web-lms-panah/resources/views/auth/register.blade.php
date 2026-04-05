<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - LMS Panah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h3 class="text-center fw-bold text-primary mb-4">Pendaftaran Akun Baru</h3>
                        
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold">Daftar Sebagai</label>
                                    <select name="role" id="roleSelect" class="form-select form-select-lg border-primary" required>
                                        <option value="atlet" {{ old('role') == 'atlet' ? 'selected' : '' }}>Atlet (Murid)</option>
                                        <option value="pelatih" {{ old('role') == 'pelatih' ? 'selected' : '' }}>Pelatih (Guru)</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>

                                <div id="fieldPelatih" class="col-md-12 mb-3" style="display: none;">
                                    <label class="form-label">Nomor Telepon/WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="0812...">
                                </div>

                                <div id="fieldAtlet" class="row p-0 m-0">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NISN (Nomor Induk Siswa Nasional)</label>
                                        <input type="text" name="nisn" class="form-control" value="{{ old('nisn') }}" placeholder="Wajib untuk Atlet">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tingkatan</label>
                                        <select name="level" class="form-select">
                                            <option value="Pemula">Pemula</option>
                                            <option value="Menengah">Menengah</option>
                                            <option value="Mahir">Mahir</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Berkas Pendukung (PDF)</label>
                                    <input type="file" name="document" class="form-control" accept="application/pdf" required>
                                    <small class="text-muted">Upload sertifikat atau ID Card dalam format PDF.</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow">Kirim Data Pendaftaran</button>
                            <p class="text-center mt-3">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('roleSelect');
        const fieldPelatih = document.getElementById('fieldPelatih');
        const fieldAtlet = document.getElementById('fieldAtlet');

        function toggleFields() {
            if (roleSelect.value === 'pelatih') {
                fieldPelatih.style.display = 'block';
                fieldAtlet.style.display = 'none';
            } else {
                fieldPelatih.style.display = 'none';
                fieldAtlet.style.display = 'flex';
            }
        }

        roleSelect.addEventListener('change', toggleFields);
        window.addEventListener('load', toggleFields); // Jalankan saat reload jika ada old value
    </script>
</body>
</html>