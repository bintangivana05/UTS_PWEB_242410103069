@extends('layouts.app')

@section('title', 'Dashboard - Sistem Manajemen Sampah')

@section('content')

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4">
            <i class="bi bi-recycle"></i> Selamat Datang, {{ $username }}!
        </h1>
        <p class="lead">Dashboard Sistem Manajemen Sampah</p>
        <p>Kelola data sampah, petugas, dan pengangkutan dengan mudah dan efisien</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-custom h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-trash3 text-success" style="font-size: 3.5rem;"></i>
                    </div>
                    <h5 class="card-title">Jenis Sampah</h5>
                    <h2 class="text-success">5</h2>
                    <p class="text-muted mb-0">Jenis Terdaftar</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-people text-primary" style="font-size: 3.5rem;"></i>
                    </div>
                    <h5 class="card-title">Petugas</h5>
                    <h2 class="text-primary">3</h2>
                    <p class="text-muted mb-0">Petugas Aktif</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom h-100 text-center">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-truck text-warning" style="font-size: 3.5rem;"></i>
                    </div>
                    <h5 class="card-title">Pengangkutan</h5>
                    <h2 class="text-warning">3</h2>
                    <p class="text-muted mb-0">Total Transaksi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="btn btn-success w-100 py-3">
                                <i class="bi bi-clipboard-data"></i><br>
                                <strong>Lihat Pengelolaan</strong>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('profile', ['username' => $username]) }}" class="btn btn-info w-100 py-3 text-white">
                                <i class="bi bi-person-circle"></i><br>
                                <strong>Lihat Profile</strong>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('logout') }}" class="btn btn-danger w-100 py-3">
                                <i class="bi bi-box-arrow-right"></i><br>
                                <strong>Logout</strong>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-info-circle text-primary"></i> Tentang Sistem</h5>
                    <p>Sistem Manajemen Sampah adalah platform digital yang membantu dalam pengelolaan data sampah, petugas, dan jadwal pengangkutan secara efisien.</p>
                    <ul>
                        <li>Kelola berbagai jenis sampah</li>
                        <li>Atur jadwal petugas</li>
                        <li>Monitor pengangkutan harian</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-bar-chart text-success"></i> Statistik Hari Ini</h5>
                    <div class="row text-center mt-3">
                        <div class="col-6">
                            <h4 class="text-primary">1</h4>
                            <p class="text-muted mb-0">Pengangkutan</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">45.0 Kg</h4>
                            <p class="text-muted mb-0">Total Berat</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
