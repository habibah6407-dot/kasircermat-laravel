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

    .aksi a {
        text-decoration: none;
        margin-right: 10px;
    }

    .edit {
        color: #333;
    }

    .hapus {
        color: #b42318;
    }
</style>

<!-- Judul halaman -->
<div class="page-header">
    <div>
        <h1>Kategori</h1>
        <p>Kelola kategori produk KasirCermat.</p>
    </div>

    <a href="#" class="btn-tambah">+ Tambah Kategori</a>
</div>

<!-- Tabel kategori -->
<div class="table-container">

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>1</td>
                <td>Makanan</td>
                <td>Produk makanan</td>
                <td class="aksi">
                    <a href="#" class="edit">Edit</a>
                    <a href="#" class="hapus">Hapus</a>
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Minuman</td>
                <td>Produk minuman</td>
                <td class="aksi">
                    <a href="#" class="edit">Edit</a>
                    <a href="#" class="hapus">Hapus</a>
                </td>
            </tr>
        </tbody>
    </table>

</div>

@endsection