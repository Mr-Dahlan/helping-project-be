<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_layanan',
        'harga',
        'satuan',
        'kategori',
        'deskripsi',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}