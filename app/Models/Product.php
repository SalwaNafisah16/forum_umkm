<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'nama_produk',
    'deskripsi',
    'harga',
    'harga_promo',
    'stok',
    'gambar',
    'status',
    'is_promo',
    'promo_start_date',
    'promo_end_date',
    'promo_start_time',
    'promo_end_time',
];

    /**
     * Produk dimiliki oleh UMKM (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'is_promo' => 'boolean',
            'promo_start_date' => 'date',
            'promo_end_date' => 'date',
        ];
    }
}
