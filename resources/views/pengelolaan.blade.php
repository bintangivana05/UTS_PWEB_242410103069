@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Halaman Pengelolaan Sampah</h1>
    <p>Selamat datang, {{ $username }}!</p>

    <h3>Data Jenis Sampah</h3>
    <ul>
        @foreach ($jenisSampah as $sampah)
            <li>{{ $sampah['nama'] }} ({{ $sampah['kategori'] }}) - Rp{{ $sampah['harga'] }}</li>
        @endforeach
    </ul>
</div>
@endsection
