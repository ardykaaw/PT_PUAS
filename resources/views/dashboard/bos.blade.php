@extends('layouts.main')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 p-0">
            @include('components.sidebar')
        </div>
        <div class="col-md-10 col-12 p-0">
            @include('components.navbar')
            <main class="main-content p-4" style="min-height: 100vh; background: #f8f9fa;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-dark fw-bold mb-0">Dashboard Admin</h1>
                    <div class="d-flex gap-2">
                        <span class="badge bg-primary px-3 py-2 rounded-pill">
                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                            Role: Admin Bos
                        </span>
                    </div>
                </div>
                
                <!-- Alert Produk Tanpa Harga -->
                @php
                    $produkTanpaHarga = \App\Models\Produk::whereNull('harga_modal')->orWhereNull('harga_jual')->count();
                @endphp
                @if($produkTanpaHarga > 0)
                <div class="alert alert-warning border-0 shadow-sm mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="alert-heading fw-bold mb-1">Produk Belum Memiliki Harga!</h6>
                            <p class="mb-0">Ada <strong>{{ $produkTanpaHarga }}</strong> produk yang belum memiliki harga modal atau harga jual. 
                            <a href="{{ route('dashboard.admin.produk') }}" class="alert-link fw-bold">Klik di sini</a> untuk mengatur harga.</p>
                        </div>
                        <div class="ms-3">
                            <a href="{{ route('dashboard.admin.produk') }}" class="btn btn-warning btn-sm fw-bold">
                                <i class="bi bi-currency-dollar me-2"></i>Atur Harga
                            </a>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-success" viewBox="0 0 24 24">
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                                            <path d="m3.3 7 8.7 5 8.7-5"/>
                                            <path d="M12 22V12"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Produk</h6>
                                        <h4 class="fw-bold text-dark mb-0">{{ number_format($totalProduk) }} <span class="badge bg-success bg-opacity-25 text-success ms-1">Unit</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-primary" viewBox="0 0 24 24">
                                            <path d="M3 7V3h4"/>
                                            <path d="m3 17 6-6"/>
                                            <circle cx="9" cy="15" r="1"/>
                                            <path d="M21 17V3a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2Z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Kategori</h6>
                                        <h4 class="fw-bold text-dark mb-0">{{ $totalKategori }} <span class="badge bg-primary bg-opacity-25 text-primary ms-1">Kategori</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-warning" viewBox="0 0 24 24">
                                            <path d="M3 9.5V21h18V9.5L12 3Z"/>
                                            <path d="M9 22V12h6v10"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Gudang</h6>
                                        <h4 class="fw-bold text-dark mb-0">{{ $totalGudang }} <span class="badge bg-warning bg-opacity-25 text-warning ms-1">Gudang</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                                        <svg width="24" height="24" fill="currentColor" class="text-info" viewBox="0 0 24 24">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/>
                                            <circle cx="9" cy="7" r="4"/>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h6 class="text-muted mb-1">Total Karyawan</h6>
                                        <h4 class="fw-bold text-dark mb-0">{{ $totalKaryawan }} <span class="badge bg-info bg-opacity-25 text-info ms-1">User</span></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0 fw-bold text-dark">
                                        <svg width="18" height="18" fill="currentColor" class="me-2 text-primary" viewBox="0 0 24 24">
                                            <path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-6"/>
                                        </svg>
                                        Grafik Penjualan Bulanan {{ date('Y') }}
                                    </h5>
                                    <a href="/dashboard/laporan" class="btn btn-outline-primary btn-sm rounded-pill">
                                        <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                            <path d="M5 12h14M12 5l7 7-7 7"/>
                                        </svg>
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div id="chartPenjualan" style="height:300px;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <svg width="18" height="18" fill="currentColor" class="me-2 text-warning" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    Stok Menipis
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                @if($lowStockProducts->count() > 0)
                                    <div class="d-flex flex-column gap-3">
                                        @foreach($lowStockProducts as $item)
                                            <div class="d-flex justify-content-between align-items-center p-3 {{ $item->jumlah < 5 ? 'bg-danger' : 'bg-warning' }} bg-opacity-10 rounded-3">
                                                <div>
                                                    <div class="fw-semibold {{ $item->jumlah < 5 ? 'text-danger' : 'text-warning' }}">{{ $item->produk->nama }}</div>
                                                    <small class="text-muted">{{ $item->produk->kategori->nama }} - {{ $item->gudang->nama }}</small>
                                                </div>
                                                <span class="badge {{ $item->jumlah < 5 ? 'bg-danger' : 'bg-warning' }} rounded-pill">{{ $item->jumlah }} Unit</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted py-4">
                                        <svg width="48" height="48" fill="currentColor" class="mb-3" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        <p class="mb-0">Semua stok aman!</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-3">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <svg width="18" height="18" fill="currentColor" class="me-2 text-success" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    Produk Terlaris
                                </h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="border-0">Ranking</th>
                                                <th class="border-0">Produk</th>
                                                <th class="border-0">Kategori</th>
                                                <th class="border-0 text-center">Total Stok</th>
                                                <th class="border-0 text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($topProducts as $index => $item)
                                            <tr>
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:32px;height:32px;">
                                                            <span class="fw-bold text-primary">{{ $index + 1 }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="fw-semibold">{{ $item->produk->nama }}</div>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge bg-light text-dark">{{ $item->produk->kategori->nama }}</span>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <span class="fw-bold text-success">{{ number_format($item->total_stok) }} Unit</span>
                                                </td>
                                                <td class="text-center align-middle">
                                                    @if($item->total_stok > 100)
                                                        <span class="badge bg-success">Stok Tinggi</span>
                                                    @elseif($item->total_stok > 50)
                                                        <span class="badge bg-warning">Stok Sedang</span>
                                                    @else
                                                        <span class="badge bg-danger">Stok Rendah</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart data from controller
    const monthlyData = @json($monthlySales);
    
    var chartPenjualan = new ApexCharts(document.querySelector('#chartPenjualan'), {
        chart: { 
            type: 'bar', 
            height: 280, 
            toolbar: { show: false },
            animations: { enabled: true, easing: 'easeinout', speed: 800 }
        },
        plotOptions: { 
            bar: { 
                horizontal: false, 
                borderRadius: 8, 
                columnWidth: '60%',
                distributed: false
            } 
        },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        series: [
            { 
                name: 'Unit Terjual', 
                data: monthlyData.map(item => item.unit)
            }
        ],
        xaxis: { 
            categories: monthlyData.map(item => item.bulan),
            labels: { style: { colors: '#6c757d' } }
        },
        yaxis: { 
            labels: { style: { colors: '#6c757d' } },
            title: { text: 'Unit Terjual' }
        },
        colors: ['#198754'],
        legend: { 
            position: 'top',
            labels: { colors: '#6c757d' }
        },
        fill: { opacity: 1 },
        grid: { 
            borderColor: '#e9ecef', 
            strokeDashArray: 4,
            xaxis: { lines: { show: true } },
            yaxis: { lines: { show: true } }
        },
        tooltip: {
            theme: 'light',
            style: { fontSize: '12px' },
            y: {
                formatter: function(val) {
                    return val + " Unit"
                }
            }
        }
    });
    chartPenjualan.render();
});
</script>

<style>
.card {
    transition: all 0.2s ease;
    overflow: hidden;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}
.btn {
    transition: all 0.2s ease;
}
.btn:hover {
    transform: translateY(-1px);
}
.badge {
    font-size: 0.75em;
}
.table > :not(caption) > * > * {
    border-bottom: 1px solid #dee2e6;
}
.table-hover > tbody > tr:hover {
    background-color: #f8f9fa;
}
@media (max-width: 991px) {
    .main-content { margin-left: 0; }
}
</style>

@endsection
