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
</style>

<div class="page-header">
    <h1>Riwayat Transaksi</h1>
    <p>Daftar transaksi penjualan yang telah dilakukan.</p>
</div>

<div class="table-container">

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total Harga</th>
                <th>Metode Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>TRX-001</td>
                <td>-</td>
                <td>-</td>
                <td>Rp 0</td>
                <td>Tunai</td>
                <td><span class="status">Selesai</span></td>
            </tr>

            <tr>
                <td>2</td>
                <td>TRX-002</td>
                <td>-</td>
                <td>-</td>
                <td>Rp 0</td>
                <td>Tunai</td>
                <td><span class="status">Selesai</span></td>
            </tr>
        </tbody>
    </table>

</div>

@endsection