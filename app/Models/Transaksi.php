<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pelanggan_id',

        'invoice',

        'total_price',
        'total_item',

        'nama_pelanggan',
        'nomor_hp',
        'alamat',

        'status_pembayaran',
        'status_laundry',

        'tanggal_order',
        'tanggal_terima',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'total_item' => 'decimal:2',

            'tanggal_order' => 'date',
            'tanggal_terima' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}