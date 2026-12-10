<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SIKAP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/sikap.css') }}" rel="stylesheet">
</head>
<body>
<div class="d-flex">

    {{-- Sidebar --}}
    <div class="sidebar-col">
        <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" style="--bs-offcanvas-width: 270px;">
            <div class="sidebar">
                <div class="sidebar-header">
                    <span class="sidebar-brand">SIKAP</span>
                    <button type="button" class="btn-close btn-close-white d-lg-none"
                            data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
                </div>

                <div class="sidebar-user">
                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                    <small>
                        {{ [
                            'admin' => 'Admin',
                            'counselor' => 'Guru BK',
                            'staff' => 'Staf Sekolah',
                            'osis' => 'OSIS Kedisiplinan',
                        ][auth()->user()->role] ?? '-' }}
                    </small>
                </div>

                <nav class="sidebar-nav">
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </nav>

                <form action="{{ route('logout') }}" method="POST" class="sidebar-footer">
                    @csrf
                    <button type="submit" class="btn btn-light w-100">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Konten --}}
    <div class="main-content flex-grow-1">
        <div class="d-lg-none p-2 bg-white border-bottom">
            <button class="btn btn-primary" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                Menu
            </button>
        </div>

        <main class="p-3 p-md-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>