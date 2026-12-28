
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Finance Management')</title>

    <!-- Memuat Bootstrap 5 untuk tampilan responsif. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Mengatur tampilan dasar sidebar dan konten utama. -->
    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 24px 20px;
            font-size: 19px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .menu-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            padding: 15px 12px 8px;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
            transition: 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: #2563eb;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background-color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar sebagai navigasi utama aplikasi. -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            Finance Management
        </div>

        <div class="sidebar-menu">

            <div class="menu-label">MENU UTAMA</div>

            <!-- Menu dashboard dapat diakses seluruh role. -->
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <div class="menu-label">MASTER DATA</div>

            <!-- Menu kategori dapat dilihat seluruh role yang login. -->
            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                Kategori
            </a>

            <div class="menu-label">TRANSAKSI</div>

            <!-- Menu transaksi akan diaktifkan ketika modul transaksi dibuat. -->
            @if (Route::has('transactions.index'))
                <a href="{{ route('transactions.index') }}"
                    class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    Data Transaksi
                </a>
            @endif

            <div class="menu-label">LAPORAN</div>

            <!-- Menu laporan akan diaktifkan ketika modul laporan dibuat. -->
            @if (Route::has('reports.index'))
                <a href="{{ route('reports.index') }}"
                    class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    Laporan Keuangan
                </a>
            @endif

            <!-- Menu administrasi hanya terlihat untuk Admin. -->
            @if (Auth::user()->role === 'admin')

                <div class="menu-label">ADMINISTRASI</div>

                @if (Route::has('users.index'))
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        Manajemen Pengguna
                    </a>
                @endif

            @endif

        </div>
    </aside>

    <!-- Area konten utama di sebelah kanan sidebar. -->
    <main class="main-content">

        <!-- Navbar informasi pengguna dan tombol logout. -->
        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <span class="fw-semibold">Finance Management System</span>
            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                    <small class="text-muted">
                        {{ ucfirst(Auth::user()->role) }}
                    </small>
                </div>

                <!-- Form logout untuk mengakhiri sesi pengguna. -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        Logout
                    </button>
                </form>

            </div>
        </div>

        <!-- Menampilkan pesan sukses dari proses sebelumnya. -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Menampilkan pesan kesalahan dari proses sebelumnya. -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Area yang akan diisi oleh masing-masing halaman. -->
        @yield('content')

    </main>

    <!-- Memuat Bootstrap JavaScript. -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
