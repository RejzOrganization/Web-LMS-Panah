<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS SSP Archery Club - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-color: #0d6efd;
            --dark-blue: #0a58ca;
            --bg-light: #f8fafc;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            overflow-x: hidden;
        }

        /* --- SIDEBAR --- */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #ffffff;
            border-right: 1px solid rgba(0,0,0,0.05);
            transition: transform var(--transition-speed) cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1060;
            display: flex;
            flex-direction: column;
        }

        /* Desktop: Sembunyikan ke kiri saat collapsed */
        #sidebar.collapsed {
            transform: translateX(calc(-1 * var(--sidebar-width)));
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #f8fafc;
        }

        .sidebar-brand {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
        }

        .nav-menu {
            flex-grow: 1;
            padding: 1.2rem;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 1.5px;
            margin: 1.5rem 0 0.8rem 0.5rem;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.1rem;
            color: #64748b;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.3rem;
            transition: all 0.2s ease;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .nav-item-link i {
            margin-right: 0.8rem;
            font-size: 1.2rem;
        }

        .nav-item-link:hover {
            background-color: #f1f5f9;
            color: var(--primary-color);
            transform: translateX(4px);
        }

        .nav-item-link.active {
            background-color: var(--primary-color);
            color: #ffffff !important;
            box-shadow: 0 10px 15px -3px rgba(13, 110, 253, 0.25);
        }

        .nav-item-link.active i { color: #ffffff; }

        .sidebar-footer {
            padding: 1.2rem;
            border-top: 1px solid #f1f5f9;
        }

        /* --- TOPBAR --- */
        .topbar {
            height: 70px;
            background: var(--primary-color);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 1040;
            transition: left var(--transition-speed) ease;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }

        .topbar.full-width { left: 0; }

        .topbar .btn-toggle {
            color: #ffffff;
            font-size: 1.6rem;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        /* --- CONTENT WRAPPER --- */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: 70px;
            padding: 2rem;
            min-height: calc(100vh - 70px);
            transition: margin-left var(--transition-speed) ease;
        }

        #content-wrapper.full-width { margin-left: 0; }

        /* --- OVERLAY & MOBILE SETTINGS --- */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(2px);
            z-index: 1050;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(calc(-1 * var(--sidebar-width)));
            }
            #sidebar.active {
                transform: translateX(0);
                box-shadow: 20px 0 25px rgba(0,0,0,0.1);
            }
            .topbar, #content-wrapper {
                left: 0;
                margin-left: 0;
                padding: 1.5rem;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }

        /* Responsive Improvements for Tables/Cards */
        .table-responsive { border: none; }
        .card { border-radius: 1rem; border: none; }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <nav id="sidebar">
        <div class="sidebar-header d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="sidebar-brand">
                <div class="bg-primary text-white rounded-3 p-1 me-2 d-inline-flex">
                    <i class="bi bi-bullseye fs-5"></i>
                </div>
                <span>SSP Archery</span>
            </a>
            <button class="btn d-lg-none text-muted" id="closeSidebar">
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
                
                @if(Auth::user()->role == 'super_admin')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-shield-lock"></i> Panel Kontrol
                    </a>
                @elseif(Auth::user()->role == 'admin')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-newspaper"></i> Kelola Berita
                    </a>
                @elseif(Auth::user()->role == 'pelatih')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Ringkasan
                    </a>
                    <a href="{{ route('jadwal.index') }}" class="nav-item-link {{ Request::is('*jadwal*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week"></i> Jadwal Latihan
                    </a>
                    <a href="{{ route('tugas.pelatih') }}" class="nav-item-link {{ Request::is('*tugas*') ? 'active' : '' }}">
                        <i class="bi bi-journal-check"></i> Tugas
                    </a>
                    <a href="{{ route('pelatih.quiz.index') }}" class="nav-item-link {{ Request::is('*quiz*') ? 'active' : '' }}">
                        <i class="bi bi-ui-checks"></i> Quiz
                    </a>
                @elseif(Auth::user()->role == 'atlet')
                    <a href="{{ route('dashboard') }}" class="nav-item-link {{ Request::is('dashboard*') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('jadwal.atlet') }}" class="nav-item-link {{ Request::is('*jadwal*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Jadwal Latihan
                    </a>
                    <a href="{{ route('tugas.atlet') }}" class="nav-item-link {{ Request::is('*tugas*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i> Tugas
                    </a>
                    <a href="{{ route('quiz.atlet') }}" class="nav-item-link {{ Request::is('*quiz*') ? 'active' : '' }}">
                        <i class="bi bi-patch-question"></i> Quiz
                    </a>
                @endif

                <div class="nav-label">Akun</div>
                <a href="{{ route('profile.index') }}" class="nav-item-link {{ Request::is('profile*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Edit Profil
                </a>
            @endauth
        </div>

        <div class="sidebar-footer">
            @auth
                <div class="d-flex align-items-center mb-3 px-1">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('uploads/avatars/'.Auth::user()->avatar) }}?v={{ time() }}" 
                            class="rounded-circle me-2 border border-2 border-primary-subtle" 
                            style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="bg-primary-subtle text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person-fill fs-5"></i>
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <p class="mb-0 fw-bold small text-dark text-truncate" style="max-width: 130px;">{{ Auth::user()->name }}</p>
                        <span class="badge bg-light text-primary border p-1" style="font-size: 0.6rem;">{{ strtoupper(Auth::user()->role) }}</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="topbar" id="topbar">
        <button class="btn-toggle" id="sidebarToggle">
            <i class="bi bi-text-indent-left"></i>
        </button>
        
        <div class="text-white text-end d-none d-md-block">
            <div class="small fw-bold">{{ date('l, d F Y') }}</div>
            <div style="font-size: 0.7rem; opacity: 0.8;">SSP Archery Club</div>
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
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            if (window.innerWidth >= 992) {
                // Desktop: Toggle collapsed state
                sidebar.classList.toggle('collapsed');
                topbar.classList.toggle('full-width');
                wrapper.classList.toggle('full-width');
            } else {
                // Mobile: Slide in/out
                sidebar.classList.toggle('active');
                overlay.classList.toggle('show');
            }
        }

        toggleBtn.addEventListener('click', toggleSidebar);
        closeBtn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Tutup otomatis saat klik menu di mobile
        document.querySelectorAll('.nav-item-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>