@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 d-none d-md-block p-0">
            @include('components.sidebar')
        </div>
        <div class="col-md-10 px-md-4">
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4" style="border-radius:1rem;">
                <div class="container-fluid">
                    <span class="navbar-brand text-success fw-bold">Gudang PT PUAS</span>
                </div>
            </nav>
            <main class="main-content">
                <h1 class="mb-4 text-success">Halo, Karyawan di Gudang {{ $nama_gudang ?? '-' }}!</h1>
                <div class="alert alert-success">Selamat datang di Dashboard Karyawan Gudang PT PUAS.</div>
            </main>
        </div>
    </div>
</div>
@endsection
