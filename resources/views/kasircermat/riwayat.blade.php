@extends('kasircermat.app')

@section('title', 'Riwayat Transaksi')
@section('heading', 'Riwayat Transaksi')
@section('subheading', 'Cari, filter, dan periksa detail transaksi tersimpan.')

@section('content')
  <div class="card accent-sky">
    <form method="GET" action="{{ route('riwayat') }}" class="toolbar">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode TRX atau kasir..." style="flex:1;min-width:200px;" />
      <select name="status">
        <option value="all" @selected(request('status', 'all') === 'all')>Semua Status</option>
        <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
        <option value="Pending" @selected(request('status') === 'Pending')>Pending</option>
      </select>
      <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    @if ($transaksis->isEmpty())
      <div class="empty">Belum ada riwayat transaksi yang cocok.</div>
    @else
      <table>
        <thead>
          <tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Metode</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody>
          @foreach ($transaksis as $trx)
            <tr>
              <td><strong>{{ $trx->kode }}</strong></td>
              <td>{{ optional($trx->tanggal)->format('d/m/Y H:i') }}</td>
              <td>{{ $trx->kasir }}</td>
              <td><span class="badge b-info">{{ $trx->metode }}</span></td>
              <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
              <td><span class="badge {{ $trx->status === 'Selesai' ? 'b-ok' : 'b-warn' }}">{{ $trx->status }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <div style="margin-top:12px;">{{ $transaksis->links() }}</div>
    @endif
  </div>
@endsection