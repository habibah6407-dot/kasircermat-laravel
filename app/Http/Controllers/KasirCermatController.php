<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KasirCermatController extends Controller
{
    public function dashboard()
    {
        $totalPendapatan = Schema::hasTable('transaksis')
            ? (float) Transaksi::where('status', 'Selesai')->sum('total')
            : 0;

        $totalTransaksi = Schema::hasTable('transaksis')
            ? Transaksi::count()
            : 0;

        $totalProduk = Schema::hasTable('produks')
            ? Produk::count()
            : 0;

        $terbaru = Schema::hasTable('transaksis')
            ? Transaksi::latest('tanggal')->take(5)->get()
            : collect();

        return view('kasircermat.dashboard', compact(
            'totalPendapatan',
            'totalTransaksi',
            'totalProduk',
            'terbaru'
        ));
    }

    public function produk()
    {
        $produk = Schema::hasTable('produks')
            ? Produk::all()
            : collect();

        return view('kasircermat.produk', compact('produk'));
    }

    public function kategori()
    {
        return view('kasircermat.kategori');
    }

    public function transaksi()
    {
        $produks = Schema::hasTable('produks')
            ? Produk::all()
            : collect();

        return view('kasircermat.transaksi', compact('produks'));
    }



    // Menyimpan pembayaran transaksi
    public function simpanTransaksi(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|integer|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
            'kasir' => 'nullable|string|max:255',
            'metode' => 'required|in:Tunai,QRIS,Transfer',
        ]);

        $idTransaksi = DB::transaction(function () use ($data) {
            $total = 0;
            $detail = [];

            foreach ($data['items'] as $item) {
                $produk = DB::table('produks')
                    ->where('id', $item['produk_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$produk || $produk->stok < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok produk ' . ($produk->nama ?? '') . ' tidak mencukupi.',
                    ]);
                }

                $subtotal = $produk->harga * $item['qty'];
                $total += $subtotal;

                $detail[] = [
                    'produk_id' => $produk->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $subtotal,
                ];

                DB::table('produks')
                    ->where('id', $produk->id)
                    ->decrement('stok', $item['qty']);
            }

            $sekarang = now();

            $id = DB::table('transaksis')->insertGetId([
                'kode' => 'TRX-' . $sekarang->format('YmdHis') . '-' . Str::upper(Str::random(5)),
                'tanggal' => $sekarang,
                'kasir' => !empty($data['kasir']) ? $data['kasir'] : 'Admin',
                'metode' => $data['metode'],
                'total' => $total,
                'status' => 'Selesai',
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ]);

            foreach ($detail as $item) {
                DB::table('transaksi_items')->insert([
                    'transaksi_id' => $id,
                    'produk_id' => $item['produk_id'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }

            return $id;
        });

        return redirect()
            ->route('riwayat')
            ->with('success', 'Transaksi berhasil disimpan!');
    }

    public function riwayat()
    {
        $query = Transaksi::query();

        if (request('q')) {
            $query->where(function ($q) {
                $q->where('kode', 'like', '%' . request('q') . '%')
                  ->orWhere('kasir', 'like', '%' . request('q') . '%');
            });
        }

        if (request('status') && request('status') !== 'all') {
            $query->where('status', request('status'));
        }

        $transaksis = $query->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('kasircermat.riwayat', compact('transaksis'));
    }

 
public function laporan()
{
    $laporan = Transaksi::where('status', 'Selesai')
        ->whereMonth('tanggal', now()->month)
        ->whereYear('tanggal', now()->year)
        ->get();

    // Menghitung total omzet
    $omzet = $laporan->sum('total');

    // Menghitung rata-rata transaksi
    $rataRata = $laporan->count() > 0
        ? $omzet / $laporan->count()
        : 0;

    // Menentukan metode pembayaran terbanyak
    $metodeTop = $laporan->count() > 0
        ? $laporan->groupBy('metode')
            ->sortByDesc(fn ($items) => $items->count())
            ->keys()
            ->first()
        : '-';

    // Mengelompokkan transaksi berdasarkan tanggal
    $harian = $laporan->groupBy(function ($item) {
        return \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d');
    })->map(function ($items, $hari) {
        return (object) [
            'hari' => $hari,
            'jumlah' => $items->count(),
            'total_hari' => $items->sum('total'),
        ];
    })->values();

    return view('kasircermat.laporan', compact(
        'laporan',
        'omzet',
        'rataRata',
        'metodeTop',
        'harian'
    ));
}

}
