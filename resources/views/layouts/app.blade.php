<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengaduan WiFi')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container navbar-flex">
            <!-- Logo di kiri -->
            <a href="{{ route('home') }}" class="navbar-brand">WiFi Complaint</a>
            <div class="nav-links">
                @auth
                    <div class="user-dropdown">
                        <button class="user-dropdown-toggle" title="Menu">☰</button>
                        <div class="user-dropdown-menu">
                            <div class="dropdown-menu-content">
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('admin.pengaduan.index') }}" class="dropdown-item">Dashboard Admin</a>
                                @else
                                    <a href="{{ route('pengaduan.create') }}" class="dropdown-item">Ajukan Keluhan</a>
                                    <a href="{{ route('pengaduan.saya') }}" class="dropdown-item">Dashboard Saya</a>

                                    <div class="dropdown-divider"></div>

                                    <div class="filter-section">
                                        <strong class="filter-title">Filter Status:</strong>
                                        <a href="{{ route('pengaduan.saya') }}" class="filter-option">Semua</a>
                                        <a href="{{ route('pengaduan.saya') }}?status=terselesaikan" class="filter-option">Sudah
                                            Selesai</a>
                                        <a href="{{ route('pengaduan.saya') }}?status=terbuka" class="filter-option">Belum
                                            Selesai</a>
                                        <a href="{{ route('pengaduan.saya') }}?status=dalam_proses" class="filter-option">Dalam
                                            Proses</a>
                                    </div>
                                @endif

                                <div class="dropdown-divider"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="logout-btn">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
    <!-- Dropdown JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.querySelector('.user-dropdown-toggle');
            const menu = document.querySelector('.user-dropdown-menu');

            if (toggle && menu) {
                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    menu.classList.toggle('show');
                });

                document.addEventListener('click', function (e) {
                    if (!e.target.closest('.user-dropdown')) {
                        menu.classList.remove('show');
                    }
                });
            }
        });
    </script>
</body>

</html>