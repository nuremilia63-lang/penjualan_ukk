@extends('layout.layout')

@section('konten')
    <!-- Hero Section -->
    <div class="text-center mb-4">
        <h1 class="fw-bold text-primary">Dashboard Penjualan</h1>
        <p class="text-muted">Ringkasan aktivitas, data, dan laporan terbaru</p>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row text-center mb-4 g-3">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-2"></i>
                    <h6 class="mt-2">300 Barang</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <i class="bi bi-truck fs-2"></i>
                    <h6 class="mt-2">50 Suplier</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-dark">
                <div class="card-body">
                    <i class="bi bi-tags fs-2"></i>
                    <h6 class="mt-2">10 Kategori</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-danger text-white">
                <div class="card-body">
                    <i class="bi bi-cash-stack fs-2"></i>
                    <h6 class="mt-2">25 Transaksi Hari Ini</h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light fw-bold">Grafik Penjualan Mingguan</div>
        <div class="card-body">
            <canvas id="grafikPenjualan"></canvas>
        </div>
    </div>

    <!-- Kotak Menu Interaktif -->
    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <a href="{{ route('barang.index') }}" class="text-decoration-none">
                <div class="card card-dashboard card-barang text-center p-4 h-100">
                    <i class="bi bi-box-seam"></i>
                    <h5 class="mt-3 fw-semibold">Data Barang</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('kasir.index') }}" class="text-decoration-none">
                <div class="card card-dashboard card-transaksi text-center p-4 h-100">
                    <i class="bi bi-cash-stack"></i>
                    <h5 class="mt-3 fw-semibold">Transaksi</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('suplier.index') }}" class="text-decoration-none">
                <div class="card card-dashboard card-suplier text-center p-4 h-100">
                    <i class="bi bi-truck"></i>
                    <h5 class="mt-3 fw-semibold">Data Suplier</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('pelanggan.index') }}" class="text-decoration-none">
                <div class="card card-dashboard card-pelanggan text-center p-4 h-100">
                    <i class="bi bi-people"></i>
                    <h5 class="mt-3 fw-semibold">Data Pelanggan</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('kategori.index') }}" class="text-decoration-none">
                <div class="card card-dashboard card-kategori text-center p-4 h-100">
                    <i class="bi bi-tags"></i>
                    <h5 class="mt-3 fw-semibold">Kategori Barang</h5>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('laporan.harian') }}" class="text-decoration-none">
                <div class="card card-dashboard card-laporan text-center p-4 h-100">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <h5 class="mt-3 fw-semibold">Laporan Penjualan</h5>
                </div>
            </a>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3">Aktivitas Terbaru</h4>
        <ul class="list-group shadow-sm">
            <li class="list-group-item">Transaksi #102 berhasil diproses</li>
            <li class="list-group-item">Barang baru ditambahkan: Laptop ASUS</li>
            <li class="list-group-item">Suplier PT Maju Jaya diperbarui</li>
        </ul>
    </div>

    <!-- Notifikasi -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3">Notifikasi</h4>
        <div class="alert alert-warning shadow-sm">
            <i class="bi bi-exclamation-triangle"></i> Stok Barang "Printer Canon" tinggal 2 unit!
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    fetch('/api/penjualan')
        .then(response => response.json())
        .then(data => {
            const labels = data.map(item => item.tanggal);
            const values = data.map(item => item.total);

            const ctx = document.getElementById('grafikPenjualan').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: values,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: true }
                    }
                }
            });
        });
});
</script>
@endpush
