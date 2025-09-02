@extends('layouts.main')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <div class="col-md-2 p-0">
            @include('components.sidebar')
        </div>
        <div class="col-md-10 col-12 p-0">
            @include('components.navbar')
            <main class="main-content p-4" style="min-height: 100vh; background: linear-gradient(135deg, #f8fafc 0%, #e9f7ef 100%);">
                
                <!-- Header Section -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="text-dark fw-bold mb-1">
                            <i class="bi bi-boxes text-success me-2"></i>
                            Stok Gudang
                        </h1>
                        <p class="text-muted mb-0">
                            @if(auth()->user()->role === 'karyawan')
                                Monitor stok produk di gudang {{ auth()->user()->gudang->nama ?? 'Anda' }}
                            @else
                                Monitor stok produk di semua gudang
                            @endif
                        </p>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="text-end">
                            <div class="h4 fw-bold text-success mb-0">{{ $totalProduk }}</div>
                            <small class="text-muted">Total Produk</small>
                        </div>
                        <div class="text-end">
                            <div class="h4 fw-bold text-primary mb-0">{{ $totalStok }}</div>
                            <small class="text-muted">Total Stok</small>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #e9f7ef 0%, #fff 100%);">
                            <div class="card-body text-center p-4">
                                <div class="bg-success bg-opacity-10 rounded-3 d-inline-flex align-items-center justify-content-center mb-3 p-3" style="width:70px;height:70px;">
                                    <svg width="36" height="36" fill="currentColor" class="text-success" viewBox="0 0 24 24">
                                        <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/>
                                        <path d="M12 6c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zm0 8c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"/>
                                    </svg>
                                </div>
                                <h3 class="fw-bold text-success mb-1">{{ $totalProduk }}</h3>
                                <p class="text-muted mb-0">Total Produk</p>
                                <small class="text-success">Produk tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #e3f2fd 0%, #fff 100%);">
                            <div class="card-body text-center p-4">
                                <div class="bg-primary bg-opacity-10 rounded-3 d-inline-flex align-items-center justify-content-center mb-3 p-3" style="width:70px;height:70px;">
                                    <svg width="36" height="36" fill="currentColor" class="text-primary" viewBox="0 0 24 24">
                                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-5 14H4v-4h11v4zm0-5H4V9h11v4zm5 5h-4V9h4v9z"/>
                                    </svg>
                                </div>
                                <h3 class="fw-bold text-primary mb-1">{{ $totalStok }}</h3>
                                <p class="text-muted mb-0">Total Stok</p>
                                <small class="text-primary">Unit tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fff3cd 0%, #fff 100%);">
                            <div class="card-body text-center p-4">
                                <div class="bg-warning bg-opacity-10 rounded-3 d-inline-flex align-items-center justify-content-center mb-3 p-3" style="width:70px;height:70px;">
                                    <svg width="36" height="36" fill="currentColor" class="text-warning" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                    </svg>
                                </div>
                                <h3 class="fw-bold text-warning mb-1">{{ $lowStock }}</h3>
                                <p class="text-muted mb-0">Stok Menipis</p>
                                <small class="text-warning">Perlu perhatian</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f8d7da 0%, #fff 100%);">
                            <div class="card-body text-center p-4">
                                <div class="bg-danger bg-opacity-10 rounded-3 d-inline-flex align-items-center justify-content-center mb-3 p-3" style="width:70px;height:70px;">
                                    <svg width="36" height="36" fill="currentColor" class="text-danger" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                </div>
                                <h3 class="fw-bold text-danger mb-1">{{ $outOfStock }}</h3>
                                <p class="text-muted mb-0">Stok Habis</p>
                                <small class="text-danger">Perlu restock</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter Section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold text-dark">
                            <svg width="18" height="18" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/>
                            </svg>
                            Pencarian & Filter
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                        <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                                    </svg>
                                    Cari Produk
                                </label>
                                <input type="text" name="search" class="form-control" placeholder="Ketik nama produk..." value="{{ $search }}">
                                <small class="text-muted">Cari berdasarkan nama produk</small>
                            </div>
                            @if(auth()->user()->role === 'bos')
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">
                                    <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                        <path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V9h2v2zm0-4h-2V5h2v2z"/>
                                    </svg>
                                    Filter Gudang
                                </label>
                                <select name="gudang_id" class="form-select">
                                    <option value="">Semua Gudang</option>
                                    @foreach($gudangs as $gudang)
                                        <option value="{{ $gudang->id }}" {{ $filterGudang == $gudang->id ? 'selected' : '' }}>
                                            {{ $gudang->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih gudang tertentu</small>
                            </div>
                            @endif
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">
                                    <svg width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                        <path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/>
                                    </svg>
                                    Filter Kategori
                                </label>
                                <select name="kategori_id" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ $filterKategori == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Pilih kategori tertentu</small>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-success w-100">
                                    <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                    </svg>
                                    Terapkan Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Stok Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold text-dark">Daftar Stok Produk</h5>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-success btn-sm" onclick="exportToExcel()">
                                    <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                                    </svg>
                                    Export Excel
                                </button>
                                <button class="btn btn-outline-primary btn-sm" onclick="printTable()">
                                    <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                        <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H8V4h10v1z"/>
                                    </svg>
                                    Print
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="stokTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 text-center px-4 py-3">No</th>
                                        <th class="border-0 px-4 py-3">Produk</th>
                                        <th class="border-0 px-4 py-3">Kategori</th>
                                        <th class="border-0 px-4 py-3">Kemasan</th>
                                        @if(auth()->user()->role === 'bos')
                                        <th class="border-0 px-4 py-3">Gudang</th>
                                        @endif
                                        <th class="border-0 text-center px-4 py-3">Stok</th>
                                        <th class="border-0 text-center px-4 py-3">Status</th>
                                        <th class="border-0 text-center px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stokGudangs as $index => $stok)
                                    <tr>
                                        <td class="text-center text-muted fw-semibold px-4 py-3">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center p-2" style="width:45px;height:45px;">
                                                    <svg width="20" height="20" fill="currentColor" class="text-primary" viewBox="0 0 24 24">
                                                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $stok->produk->nama ?? 'N/A' }}</div>
                                                    @if($stok->produk->harga_jual)
                                                        <small class="text-success">
                                                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                                            </svg>
                                                            Rp {{ number_format($stok->produk->harga_jual, 0, ',', '.') }}
                                                        </small>
                                                    @else
                                                        <small class="text-warning">
                                                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                                            </svg>
                                                            Belum ada harga jual
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($stok->produk->kategori)
                                                <span class="badge bg-info px-3 py-2">
                                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                        <path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/>
                                                    </svg>
                                                    {{ $stok->produk->kategori->nama }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary px-3 py-2">
                                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                                    </svg>
                                                    Tidak ada kategori
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($stok->produk->isi_per_kemasan && $stok->produk->satuan)
                                                <span class="badge bg-light text-dark px-3 py-2">
                                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                                    </svg>
                                                    {{ $stok->produk->isi_per_kemasan }} {{ $stok->produk->satuan }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        @if(auth()->user()->role === 'bos')
                                        <td class="px-4 py-3">
                                            @if($stok->gudang)
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="bg-secondary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center p-1" style="width:32px;height:32px;">
                                                        <svg width="18" height="18" fill="currentColor" class="text-secondary" viewBox="0 0 24 24">
                                                            <path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v2zm0-4h-2v-2h2v2zm0-4h-2V9h2v2zm0-4h-2V5h2v2z"/>
                                                        </svg>
                                                    </div>
                                                    <span class="badge bg-secondary px-3 py-2">{{ $stok->gudang->nama }}</span>
                                                </div>
                                            @else
                                                <span class="badge bg-danger px-3 py-2">
                                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                                    </svg>
                                                    Gudang tidak ditemukan
                                                </span>
                                            @endif
                                        </td>
                                        @endif
                                        <td class="text-center px-4 py-3">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="fw-bold fs-4 
                                                        @if($stok->jumlah == 0) text-danger
                                                        @elseif($stok->jumlah < 10) text-warning
                                                        @else text-success @endif">
                                                        {{ $stok->jumlah }}
                                                    </span>
                                                    <small class="text-muted">unit</small>
                                                </div>
                                                @if($stok->jumlah > 0)
                                                    <div class="progress" style="width: 60px; height: 6px;">
                                                        <div class="progress-bar 
                                                            @if($stok->jumlah < 10) bg-warning
                                                            @else bg-success @endif" 
                                                            style="width: {{ min(100, ($stok->jumlah / 100) * 100) }}%">
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center px-4 py-3">
                                            @if($stok->jumlah == 0)
                                                <span class="badge bg-danger px-3 py-2">
                                                    <i class="bi bi-x-circle me-1"></i>Stok Habis
                                                </span>
                                                <div class="mt-1">
                                                    <small class="text-danger">Perlu restock segera!</small>
                                                </div>
                                            @elseif($stok->jumlah < 10)
                                                <span class="badge bg-warning px-3 py-2">
                                                    <i class="bi bi-exclamation-triangle me-1"></i>Stok Menipis
                                                </span>
                                                <div class="mt-1">
                                                    <small class="text-warning">Perlu perhatian</small>
                                                </div>
                                            @else
                                                <span class="badge bg-success px-3 py-2">
                                                    <i class="bi bi-check-circle me-1"></i>Stok Aman
                                                </span>
                                                <div class="mt-1">
                                                    <small class="text-success">Stok mencukupi</small>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center px-4 py-3">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-outline-primary btn-sm" title="Detail Stok" onclick="showDetail({{ $stok->id }})">
                                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                                    </svg>
                                                    Detail
                                                </button>
                                                <button class="btn btn-outline-success btn-sm" title="Tambah Stok" onclick="addStock({{ $stok->id }})">
                                                    <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                                    </svg>
                                                    Tambah
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'bos' ? '8' : '7' }}" class="text-center py-5">
                                            <div class="text-muted">
                                                <svg width="64" height="64" fill="currentColor" class="d-block mb-3 mx-auto text-muted" viewBox="0 0 24 24">
                                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                                </svg>
                                                <h5>Tidak ada data stok</h5>
                                                <p>Belum ada produk yang tersimpan di gudang</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Chart Section (Admin Only) -->
                @if(auth()->user()->role === 'bos' && $chartData)
                <div class="row g-4 mt-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold text-dark">Distribusi Stok per Gudang</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="gudangChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold text-dark">Top 5 Produk Terbanyak</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column gap-3">
                                    @foreach($stokGudangs->take(5) as $index => $stok)
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center p-2" style="width:38px;height:38px;">
                                                <span class="fw-bold text-primary fs-6">{{ $index + 1 }}</span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark">{{ $stok->produk->nama ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $stok->gudang->nama ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-success">{{ $stok->jumlah }} unit</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </main>
        </div>
    </div>
</div>

<!-- Modal Detail Stok -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="detailModalLabel">Detail Stok Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="detailModalBody">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Stok -->
<div class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="addStockModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="addStockModalLabel">Tambah Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addStockForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jumlah Tambahan</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                        <small class="text-muted">Masukkan jumlah stok yang akan ditambahkan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan stok..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold">Tambah Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart initialization (Admin only)
@if(auth()->user()->role === 'bos' && $chartData)
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('gudangChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartData->pluck('nama_gudang')) !!},
            datasets: [{
                data: {!! json_encode($chartData->pluck('total_stok')) !!},
                backgroundColor: [
                    '#28a745',
                    '#17a2b8',
                    '#ffc107',
                    '#dc3545',
                    '#6f42c1'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
@endif

// Functions
function showDetail(stokId) {
    // TODO: Implement detail view
    Swal.fire({
        title: 'Detail Stok',
        text: 'Fitur detail stok akan segera tersedia!',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#0d6efd'
    });
}

function addStock(stokId) {
    // TODO: Implement add stock
    Swal.fire({
        title: 'Tambah Stok',
        text: 'Fitur tambah stok akan segera tersedia!',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#28a745'
    });
}

function exportToExcel() {
    // TODO: Implement Excel export
    Swal.fire({
        title: 'Export Excel',
        text: 'Fitur export Excel akan segera tersedia!',
        icon: 'info',
        confirmButtonText: 'OK',
        confirmButtonColor: '#28a745'
    });
}

function printTable() {
    window.print();
}

// Auto refresh every 30 seconds
setInterval(function() {
    // TODO: Implement auto refresh
}, 30000);
</script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        toast: true,
        position: 'top-end',
        background: '#d4edda',
        color: '#155724',
        iconColor: '#28a745'
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '{{ session('error') }}',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        toast: true,
        position: 'top-end',
        background: '#f8d7da',
        color: '#721c24',
        iconColor: '#dc3545'
    });
});
</script>
@endif

@endsection
