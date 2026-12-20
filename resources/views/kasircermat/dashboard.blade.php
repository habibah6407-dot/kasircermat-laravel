@extends('kasircermat.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Selamat datang di halaman Admin KasirCermat.')

@section('content')
  <div class="grid-3">
    <div class="card accent-emerald">
      <div class="kpi-label">Total Pendapatan</div>
      <div class="kpi-val">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
      <div class="kpi-foot">Akumulasi transaksi selesai</div>
    </div>
    <div class="card accent-sky">
      <div class="kpi-label">Total Transaksi</div>
      <div class="kpi-val">{{ $totalTransaksi }}</div>
      <div class="kpi-foot">Tercatat di database</div>
    </div>
    <div class="card accent-amber">
      <div class="kpi-label">Total Produk</div>
      <div class="kpi-val">{{ $totalProduk }}</div>
      <div class="kpi-foot">Produk aktif</div>
    </div>
  </div>

  <div class="card">
    <h2 style="font-size:15px;margin-bottom:12px;">Transaksi Terbaru</h2>
    @if ($terbaru->isEmpty())
      <div class="empty">Belum ada transaksi. <a href="{{ route('transaksi') }}">Buat transaksi pertama</a>.</div>
    @else
      <table>
        <thead>
          <tr><th>Kode Transaksi</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          @foreach ($terbaru as $trx)
            <tr>
              <td><strong>{{ $trx->kode }}</strong></td>
              <td>{{ optional($trx->tanggal)->format('d/m/Y H:i') }}</td>
              <td>{{ $trx->kasir }}</td>
              <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
              <td><span class="badge {{ $trx->status === 'Selesai' ? 'b-ok' : 'b-warn' }}">{{ $trx->status }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
@endsection