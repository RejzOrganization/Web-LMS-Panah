<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS Panah - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0d6efd;
            --dark-blue: #0a58ca;
            --bg-light: #f4f7f6;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            transition: all 0.3s;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #ffffff;
            border-right: 1px solid #e9ecef;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1001;
            display: flex;
            flex-direction: column;
        }

        /* Sidebar saat ditutup */
        #sidebar.collapsed {
            left: calc(-1 * var(--sidebar-width));
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #f8f9fa;
        }

        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .nav-menu {
            flex-grow: 1;
            padding: 1rem;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #adb5bd;
            letter-spacing: 1px;
            margin: 1.5rem 0 0.5rem 0.5rem;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: #495057;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.2rem;
            transition: all 0.2s;
            font-weight: 500;
        }

        .nav-item-link i {
            margin-right: 0.8rem;
            font-size: 1.1rem;
        }

        .nav-item-link:hover {
            background-color: #f1f4f9;
            color: var(--primary-color);
        }

        .nav-item-link.active {
            background-color: var(--primary-color);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2);
        }

        /* Topbar Biru */
        .topbar {
            height: 65px;
            background: var(--primary-color);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Topbar saat sidebar ditutup */
        .topbar.full-width {
            left: 0;
        }

        .topbar .btn-toggle {
            color: white;
            font-size: 1.5rem;
            padding: 0;
            border: none;
            background: none;
        }

        /* Wrapper Konten */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: 65px;
            padding: 2rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #content-wrapper.full-width {
            margin-left: 0;
        }

        .sidebar-footer {
            padding: 1rem;
            background: #f8f9fa;
        }

        @media (max-width: 991.98px) {
            #sidebar { left: calc(-1 * var(--sidebar-width)); }
            #sidebar.active { left: 0; }
            .topbar, #content-wrapper { left: 0; margin-left: 0; }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <nav id="sidebar">
        <div class="sidebar-header d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="sidebar-brand">
                <i class="bi bi-bullseye me-2"></i>LMS PANAH
            </a>
            <button class="btn d-lg-none" id="closeSidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="nav-menu">
            <div class="nav-label">Utama</div>
            <a href="{{ url('/') }}" class="nav-item-link {{ Request::is('/') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> Beranda
            </a>

            @auth
                <div class="nav-label">Menu {{ ucfirst(Auth::user()->role) }}</div>
                
                {{-- Menu Khusus Super Admin --}}
                @if(Auth::user()->role == 'super_admin')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-shield-lock"></i> Panel Super Admin
                    </a>

                {{-- Menu Khusus Admin Berita --}}
                @elseif(Auth::user()->role == 'admin')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-newspaper"></i> Kelola Berita
                    </a>

                {{-- Menu Khusus Pelatih --}}
                @elseif(Auth::user()->role == 'pelatih')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-person-video3"></i> Dashboard Pelatih
                    </a>
                    <a href="{{ route('jadwal.index') }}" class="nav-item-link {{ Request::is('jadwal*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event"></i> Jadwal Latihan
                    </a>
                    <a href="{{ route('tugas.pelatih') }}" class="nav-item-link {{ Request::is('pelatih/tugas*') ? 'active' : '' }}">
                        <i class="bi bi-journal-check"></i> Tugas
                    </a>
                    <a href="{{ route('pelatih.quiz.index') }}" class="nav-item-link {{ Request::is('pelatih/quiz*') ? 'active' : '' }}">
                        <i class="bi bi-ui-checks"></i> Quiz
                    </a>

                {{-- Menu Khusus Atlet --}}
                @elseif(Auth::user()->role == 'atlet')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-mortarboard"></i> Dashboard Atlet
                    </a>
                    <a href="{{ route('jadwal.atlet') }}" class="nav-item-link {{ Request::is('atlet/jadwal*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Jadwal Latihan
                    </a>
                    <a href="{{ route('tugas.atlet') }}" class="nav-item-link {{ Request::is('atlet/tugas*') ? 'active' : '' }}">
                        <i class="bi bi-journal-check"></i> Tugas
                    </a>
                    <a href="{{ route('quiz.atlet') }}" class="nav-item-link {{ Request::is('atlet/quiz*') ? 'active' : '' }}">
                        <i class="bi bi-ui-checks"></i> Quiz
                    </a>
                @endif

                {{-- MENU INI BISA DIAKSES SEMUA ROLE TERMASUK ATLET --}}
                <div class="nav-label">Konfigurasi Akun</div>
                <a href="{{ route('profile.index') }}" class="nav-item-link {{ Request::is('profile*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Edit Profil
                </a>
            @endauth
        </div>

        <div class="sidebar-footer">
            @auth
                <div class="d-flex align-items-center mb-3 px-2">
                    {{-- Perbaikan Foto Profil Sidebar --}}
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('uploads/avatars/'.Auth::user()->avatar) }}?v={{ time() }}" 
                            class="rounded-circle me-2 border border-2 border-primary" 
                            style="width: 38px; height: 38px; object-fit: cover;">
                    @else
                        <i class="bi bi-person-circle fs-3 text-primary me-2"></i>
                    @endif
                    
                    <div class="overflow-hidden">
                        <p class="mb-0 fw-bold small text-dark text-truncate">{{ Auth::user()->name }}</p>
                        <span class="text-muted" style="font-size: 0.65rem;">{{ strtoupper(Auth::user()->role) }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold shadow-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100 fw-bold mb-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm w-100 fw-bold">Daftar</a>
            @endauth
        </div>
    </nav>

    <div class="topbar" id="topbar">
        <button class="btn-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        
        <div class="d-flex align-items-center text-white">
            <div class="text-end me-3 d-none d-md-block">
                <div class="small fw-bold">{{ date('l, d F Y') }}</div>
                <div style="font-size: 0.7rem; opacity: 0.8;">LMS Panahan Indonesia</div>
            </div>
            <div class="vr me-3 opacity-25"></div>
            <i class="bi bi-bell-fill fs-5 me-2"></i>
        </div>
    </div>

    <div id="content-wrapper">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const sidebar = document.getElementById('sidebar');
        const topbar = document.getElementById('topbar');
        const wrapper = document.getElementById('content-wrapper');
        const toggleBtn = document.getElementById('sidebarToggle');
        const closeBtn = document.getElementById('closeSidebar');

        // Fungsi Toggle Sidebar
        function toggleSidebar() {
            if (window.innerWidth > 992) {
                // Desktop Mode: Geser & Lebarkan konten
                sidebar.classList.toggle('collapsed');
                topbar.classList.toggle('full-width');
                wrapper.classList.toggle('full-width');
            } else {
                // Mobile Mode: Slide in/out
                sidebar.classList.toggle('active');
            }
        }

        toggleBtn.addEventListener('click', toggleSidebar);
        closeBtn.addEventListener('click', toggleSidebar);

        // Menutup sidebar saat klik di luar area pada mobile
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickInsideToggle = toggleBtn.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickInsideToggle && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>