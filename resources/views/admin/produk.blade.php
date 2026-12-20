@extends('layouts.app')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-size: 26px;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #777;
    }

    .btn-tambah {
        padding: 11px 18px;
        background: #222;
        color: white;
        text-decoration: none;
        border-radius: 6px;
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

    .btn-edit {
        color: #333;
        text-decoration: none;
        margin-right: 10px;
    }

    .btn-hapus {
        color: #b42318;
        text-decoration: none;
    }
</style>

<div class="page-header">
    <div>
        <h1>Kelola Produk</h1>
        <p>Daftar produk yang tersedia di KasirCermat.</p>
    </div>

    <a href="#" class="btn-tambah">+ Tambah Produk</a>
</div>

<div class="table-container">

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Contoh Produk</td>
                <td>Makanan</td>
                <td>Rp 10.000</td>
                <td>20</td>
                <td>
                    <a href="#" class="btn-edit">Edit</a>
                    <a href="#" class="btn-hapus">Hapus</a>
                </td>
            </tr>
        </tbody>
    </table>

</div>

@endsection