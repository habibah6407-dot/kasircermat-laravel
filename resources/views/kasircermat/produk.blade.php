
@extends('kasircermat.app')

@section('title', 'Data Produk')
@section('heading', 'Data Produk')
@section('subheading', 'Kelola dan lihat daftar produk.')

@section('content')
<div class="card accent-sky">

    <h3>Daftar Produk</h3>

    @if ($produk->isEmpty())
        <div class="empty">Belum ada data produk.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($produk as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
@endsection
