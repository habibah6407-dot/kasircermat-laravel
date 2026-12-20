<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('produks')) {
            Schema::create('produks', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->unsignedBigInteger('harga');
                $table->unsignedInteger('stok')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('transaksis')) {
            Schema::create('transaksis', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->dateTime('tanggal');
                $table->string('kasir')->default('Admin');
                $table->string('metode')->default('Tunai');
                $table->unsignedBigInteger('total')->default(0);
                $table->string('status')->default('Selesai');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('transaksi_items')) {
            Schema::create('transaksi_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaksi_id')->constrained('transaksis')->cascadeOnDelete();
                $table->foreignId('produk_id')->constrained('produks')->restrictOnDelete();
                $table->unsignedInteger('qty');
                $table->unsignedBigInteger('harga_satuan');
                $table->unsignedBigInteger('subtotal');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_items');
        Schema::dropIfExists('transaksis');
        Schema::dropIfExists('produks');
    }
};