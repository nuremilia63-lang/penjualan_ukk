<!DOCTYPE html>
<html lang="id">
<head>
    <title>Aplikasi Penjualan</title> 
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
        }
        /* Hamburger menu */
        .btn-menu {
            border: none;
            background: transparent;
            font-size: 1.8rem;
            color: #343a40;
        }
        .btn-menu:hover {
            color: #0d6efd;
        }
        /* Card dashboard */
        .card-dashboard {
            border: none;
            border-radius: 16px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            cursor: pointer;
            color: #fff;
        }
        .card-dashboard:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 24px rgba(0,0,0,0.15);
        }
        /* Warna khusus tiap card */
        .card-barang { background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); }
        .card-transaksi { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .card-suplier { background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); }
        .card-pelanggan { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); }
        .card-kategori { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); }
        .card-laporan { background: linear-gradient(135deg, #434343 0%, #000000 100%); }
        .card-dashboard i {
            font-size: 3rem;
        }
        footer {
            background: #212529;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="container-fluid flex-grow-1">
        <!-- Hamburger menu di kanan atas -->
        <div class="d-flex justify-content-end p-3">
            <div class="dropdown">
                <button class="btn-menu" type="button" id="menuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="menuDropdown">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Konten -->
        <div class="row">
            <div class="col bg-light p-4">
                @yield('konten')
            </div>
        </div>
    </div>

    {{-- <!-- Footer -->
    <footer class="text-white py-3 text-center mt-auto">
        <small>&copy; 2026 Aplikasi Penjualan</small>
    </footer> --}}

    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
