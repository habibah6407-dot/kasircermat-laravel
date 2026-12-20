@extends('layouts.app')

@section('content')

<style>
    .page-header {
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-size: 26px;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #777;
    }

    .card-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .card {
        padding: 22px;
        border: 1px solid #eee;
        border-radius: 10px;
    }

    .card p {
        color: #777;
        margin-bottom: 15px;
    }

    .card h2 {
        font-size: 24px;
    }

    .report-container {
        padding: 20px;
        border: 1px solid #eee;
        border-radius: 10px;
    }

    .report-container h3 {
        margin-bottom: 20px;
    }

    .report-container p {
        margin-bottom: 15px;
        color: #555;
    }

    @media (max-width: 768px) {
        .card-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Judul halaman -->
<div class="page-header">
    <h1>Laporan Penjualan</h1>
    <p>Ringkasan hasil penjualan KasirCermat.</p>
</div>

<!-- Ringkasan laporan -->
<div class="card-container">

    <div class="card">
        <p>Total Pendapatan</p>
        <h2>Rp 0</h2>
    </div>

    <div class="card">
        <p>Total Transaksi</p>
        <h2>0</h2>
    </div>

    <div class="card">
        <p>Produk Terjual</p>
        <h2>0</h2>
    </div>

</div>

<!-- Informasi laporan -->
<div class="report-container">

    <h3>Informasi Penjualan</h3>

    <p>Periode Laporan: Belum tersedia</p>

    <p>Total Penjualan: Rp 0</p>

    <p>Jumlah Transaksi: 0 transaksi</p>

    <p>Produk Terjual: 0 produk</p>

</div>

@endsection