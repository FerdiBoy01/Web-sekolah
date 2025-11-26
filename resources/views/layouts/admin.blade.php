<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>

    <!-- 1. Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 2. Font Awesome Icons (CDN) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- 3. Custom Admin CSS -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>ADMIN DOSEN</h4>
        </div>

        <!-- Menu Dashboard -->
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>

        <div class="menu-label">Konten Website</div>

        <!-- Menu Berita (selesai) -->
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fas fa-tags me-2"></i> Kategori Berita
        </a>

        <!-- Menu Berita (selesai) -->
        <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
            <i class="fas fa-newspaper me-2"></i> Data Berita
        </a>

        <!-- Menu Data Guru (selesai) -->
        <!-- Fungsi request()->routeIs() membuat menu menyala (active) saat dibuka -->
        <a href="{{ route('admin.teachers.index') }}" class="{{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
            <i class="fas fa-chalkboard-teacher me-2"></i> Data Dosen
        </a>

        <!-- Menu Galeri (SUDAH AKTIF) -->
        <a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
            <i class="fas fa-images me-2"></i> Galeri Foto
        </a>
        <!-- Menu Prestasi (SUDAH AKTIF) -->
        <a href="{{ route('admin.achievements.index') }}" class="{{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
            <i class="fas fa-trophy me-2"></i> Data Prestasi
        </a>
        <!-- Menu Organisasi & Ekstrakurikuler -->
        <a href="{{ route('admin.organizations.index') }}" class="{{ request()->routeIs('admin.organizations.*') ? 'active' : '' }}">
            <i class="fas fa-users me-2"></i> Organisasi & Ekskul
        </a>

        <div class="menu-label">Pengaturan</div>
        <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fas fa-school me-2"></i> Identitas Sekolah
        </a>
        <!-- Menu Fasilitas -->
        <a href="{{ route('admin.facilities.index') }}" class="{{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
            <i class="fas fa-building me-2"></i> Fasilitas Sekolah
        </a>
        <!-- Menu Pengaturan Akademik (Kurikulum & Struktur) -->
        <a href="{{ route('admin.academic.settings') }}" class="{{ request()->routeIs('admin.academic.*') ? 'active' : '' }}">
            <i class="fas fa-book-open me-2"></i> Kurikulum & Struktur
        </a>

        <a href="#">
            <i class="fas fa-users-cog me-2"></i> Manajemen User
        </a>

        <div class="p-3 mt-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 btn-sm">
                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <h5 class="page-title">@yield('title', 'Admin Dashboard')</h5>
            <div class="user-profile">
                <span>Hi, {{ Auth::user()->name }}</span>
                <i class="fas fa-user-circle fa-2x text-secondary"></i>
            </div>
        </div>

        <!-- Dynamic Content -->
        <div class="content-body">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="admin-footer">
            <small>&copy; {{ date('Y') }} Sistem Informasi Sekolah - Developed with Laravel 10</small>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>