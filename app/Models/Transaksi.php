<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    protected $fillable = ['kode', 'tanggal', 'kasir', 'metode', 'total', 'status'];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(TransaksiItem::class);
    }
}