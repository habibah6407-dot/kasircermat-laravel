@extends('kasircermat.app')

@section('title', 'Laporan')
@section('heading', 'Laporan Penjualan')
@section('subheading', 'Rekap omzet, rata-rata transaksi, dan cetak laporan.')

@section('content')
  <div class="grid-3">
    <div class="card accent-indigo">
      <div class="kpi-label">Omzet Periode Ini</div>
      <div class="kpi-val">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
      <div class="kpi-foot">Transaksi berstatus Selesai</div>
    </div>
    <div class="card accent-emerald">
      <div class="kpi-label">Rata-rata / Transaksi</div>
      <div class="kpi-val">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
      <div class="kpi-foot">Otomatis dari database</div>
    </div>
    <div class="card accent-amber">
      <div class="kpi-label">Metode Terbanyak</div>
      <div class="kpi-val">{{ $metodeTop }}</div>
      <div class="kpi-foot">Distribusi pembayaran</div>
    </div>
  </div>

  <div class="card">
    <div class="toolbar">
      <h2 style="font-size:15px;flex:1;margin:0;">Ringkasan Harian</h2>
      <button type="button" class="btn btn-primary no-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @if ($harian->isEmpty())
      <div class="empty">Belum ada data laporan harian.</div>
    @else
      <table>
        <thead>
          <tr><th>Tanggal</th><th>Jumlah Transaksi</th><th>Total Omzet</th></tr>
        </thead>
        <tbody>
          @foreach ($harian as $row)
            <tr>
              <td>{{ \Carbon\Carbon::parse($row->hari)->format('d/m/Y') }}</td>
              <td>{{ $row->jumlah }}</td>
              <td><strong>Rp {{ number_format($row->total_hari, 0, ',', '.') }}</strong></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
@endsection