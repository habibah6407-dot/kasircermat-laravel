@extends('layouts.app')

@section('content')

<style>
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 26px;
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: #777;
    }

    .date {
        color: #555;
        font-size: 14px;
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
        background: white;
    }

    .card p {
        color: #777;
        margin-bottom: 15px;
    }

    .card h2 {
        font-size: 25px;
    }

    .section {
        margin-bottom: 25px;
    }

    .section h3 {
        margin-bottom: 18px;
    }

    .table-container {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    th {
        color: #777;
        font-size: 14px;
    }

    td {
        font-size: 14px;
    }

    .status {
        background: #eee;
        padding: 6px 10px;
        border-radius: 5px;
    }

    @media (max-width: 768px) {
        .card-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Header Dashboard -->
<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p>Selamat datang di halaman Admin KasirCermat.</p>
    </div>

    <div class="date">
        Panel Administrator
    </div>
</div>

<!-- Ringkasan Penjualan -->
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
        <p>Total Produk</p>
        <h2>0</h2>
    </div>

</div>

<!-- Transaksi Terbaru -->
<div class="section">

    <h3>Transaksi Terbaru</h3>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>TRX-001</td>
                    <td>-</td>
                    <td>-</td>
                    <td>Rp 0</td>
                    <td>
                        <span class="status">Selesai</span>
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</div>

@endsection