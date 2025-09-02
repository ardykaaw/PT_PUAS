@extends('layouts.main')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 p-0">
            @include('components.sidebar')
        </div>
        <div class="col-md-10 col-12 p-0">
            @include('components.navbar')
            <main class="main-content modern-bg p-4" style="min-height: 100vh;">
                <h1 class="mb-4 text-success fw-bold">Halo, Karyawan di Gudang {{ $nama_gudang ?? '-' }}!</h1>
                <div class="row g-4 mb-4">
                    <div class="col-lg-4 col-md-6 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-lg rounded-4 card-dashboard h-100 position-relative overflow-hidden">
                            <div class="icon-floating bg-success bg-opacity-25">
                                <svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' fill='none' stroke='#198754' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='lucide lucide-box' viewBox='0 0 24 24'><path d='M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z'/><path d='m3.3 7 8.7 5 8.7-5'/><path d='M12 22V12'/></svg>
                            </div>
                            <div class="card-body py-4 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">1.250 <span class="badge badge-glass text-success ms-1">Unit</span></h3>
                                <div class="text-muted">Total Stok</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-lg rounded-4 card-dashboard h-100 position-relative overflow-hidden">
                            <div class="icon-floating bg-primary bg-opacity-25">
                                <svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' fill='none' stroke='#0d6efd' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='lucide lucide-arrow-down-circle' viewBox='0 0 24 24'><circle cx='12' cy='12' r='10'/><path d='M8 12l4 4 4-4'/><path d='M12 8v8'/></svg>
                            </div>
                            <div class="card-body py-4 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">320 <span class="badge badge-glass text-primary ms-1">Bulan ini</span></h3>
                                <div class="text-muted">Produk Masuk</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-lg rounded-4 card-dashboard h-100 position-relative overflow-hidden">
                            <div class="icon-floating bg-danger bg-opacity-25">
                                <svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' fill='none' stroke='#dc3545' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='lucide lucide-arrow-up-circle' viewBox='0 0 24 24'><circle cx='12' cy='12' r='10'/><path d='M16 12l-4-4-4 4'/><path d='M12 16V8'/></svg>
                            </div>
                            <div class="card-body py-4 d-flex flex-column align-items-center justify-content-center">
                                <h3 class="fw-bold mb-1">210 <span class="badge badge-glass text-danger ms-1">Bulan ini</span></h3>
                                <div class="text-muted">Produk Keluar</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-lg-7 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="fw-bold mb-3">Grafik Produk Masuk & Keluar</h5>
                                <div id="produkApexChart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-12 mb-3">
                        <div class="card card-glass border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="fw-bold mb-3">Stok per Kategori</h5>
                                <div id="kategoriApexChart"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    .modern-bg {
        background: linear-gradient(135deg, #e9f7ef 0%, #fff 100%);
        border-radius: 1.5rem;
    }
    .card-glass {
        background: rgba(255,255,255,0.85);
        backdrop-filter: blur(6px);
        box-shadow: 0 8px 32px 0 rgba(34,139,34,0.10);
        border: 1px solid rgba(34,139,34,0.07);
        transition: box-shadow 0.18s, transform 0.18s;
        overflow: visible !important;
    }
    .card-glass:hover {
        box-shadow: 0 16px 48px 0 rgba(34,139,34,0.18);
        transform: translateY(-4px) scale(1.04);
    }
    .icon-floating {
        position: absolute;
        top: -24px;
        left: 50%;
        transform: translateX(-50%);
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: 0 2px 8px 0 rgba(34,139,34,0.10);
        z-index: 2;
    }
    .card-dashboard .card-body {
        padding-top: 3.5rem !important;
    }
    .badge-glass {
        background: rgba(25,135,84,0.08);
        border-radius: 0.75rem;
        font-size: 0.95em;
        font-weight: 600;
        padding: 0.4em 0.8em;
        box-shadow: 0 1px 4px 0 rgba(25,135,84,0.07);
    }
    @media (max-width: 991px) {
        .main-content { margin-left: 0; }
        .icon-floating { top: -18px; width: 44px; height: 44px; }
        .card-dashboard .card-body { padding-top: 2.5rem !important; }
    }
</style>
<!-- ApexCharts CDN -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    var optionsBar = {
        chart: { type: 'bar', height: 260, toolbar: { show: false } },
        plotOptions: { bar: { horizontal: false, borderRadius: 6, columnWidth: '55%' } },
        dataLabels: { enabled: false },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        series: [
            { name: 'Produk Masuk', data: [30, 45, 60, 40, 55, 70, 65, 80, 75, 60, 50, 40] },
            { name: 'Produk Keluar', data: [20, 35, 50, 30, 45, 60, 55, 70, 65, 50, 40, 30] }
        ],
        xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] },
        colors: ['#0d6efd', '#dc3545'],
        legend: { position: 'top' },
        fill: { opacity: 1 },
        grid: { borderColor: '#e9f7ef', strokeDashArray: 4 },
    };
    var chartBar = new ApexCharts(document.querySelector("#produkApexChart"), optionsBar);
    chartBar.render();

    var optionsDonut = {
        chart: { type: 'donut', height: 260 },
        labels: ['Elektronik', 'Makanan', 'Minuman', 'Lainnya'],
        series: [400, 300, 200, 100],
        colors: ['#198754', '#0d6efd', '#ffc107', '#6c757d'],
        legend: { position: 'bottom' },
        dataLabels: { enabled: false },
        stroke: { width: 0 },
        plotOptions: { pie: { donut: { size: '70%' } } },
    };
    var chartDonut = new ApexCharts(document.querySelector("#kategoriApexChart"), optionsDonut);
    chartDonut.render();
</script>
@endsection
