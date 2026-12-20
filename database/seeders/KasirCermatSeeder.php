<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Database\Seeder;

class KasirCermatSeeder extends Seeder
{
    public function run(): void
    {
        $daftarProduk = [
            ['nama' => 'Air Mineral 600ml', 'harga' => 4000, 'stok' => 50],
            ['nama' => 'Kopi Susu Botol', 'harga' => 12000, 'stok' => 30],
            ['nama' => 'Roti Coklat', 'harga' => 8000, 'stok' => 25],
            ['nama' => 'Mie Instan Cup', 'harga' => 7000, 'stok' => 40],
        ];

        $produkModels = [];
        foreach ($daftarProduk as $p) {
            $produkModels[] = Produk::firstOrCreate(['nama' => $p['nama']], $p);
        }

        if (Transaksi::count() === 0) {
            $trx1 = Transaksi::create([
                'kode'    => 'TRX-001',
                'tanggal' => now()->subHours(2),
                'kasir'   => 'Admin',
                'metode'  => 'Tunai',
                'total'   => 24000,
                'status'  => 'Selesai',
            ]);

            TransaksiItem::create([
                'transaksi_id' => $trx1->id,
                'produk_id'    => $produkModels[1]->id,
                'qty'          => 2,
                'harga_satuan' => 12000,
                'subtotal'     => 24000,
            ]);

            $trx2 = Transaksi::create([
                'kode'    => 'TRX-002',
                'tanggal' => now()->subHour(),
                'kasir'   => 'Kasir 1',
                'metode'  => 'QRIS',
                'total'   => 16000,
                'status'  => 'Selesai',
            ]);

            TransaksiItem::create([
                'transaksi_id' => $trx2->id,
                'produk_id'    => $produkModels[2]->id,
                'qty'          => 2,
                'harga_satuan' => 8000,
                'subtotal'     => 16000,
            ]);
        }
    }
}