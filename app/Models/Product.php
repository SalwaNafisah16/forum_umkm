<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'product_category_id',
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

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function scopeCurrentPromotion(Builder $query, DateTimeInterface $now): Builder
    {
        return $query->where('is_promo', true)
            ->whereRaw("TIMESTAMP(promo_start_date, COALESCE(promo_start_time, '00:00:00')) <= ?", [$now])
            ->whereRaw("TIMESTAMP(promo_end_date, COALESCE(promo_end_time, '23:59:59')) >= ?", [$now]);
    }

    public function scopeUpcomingPromotion(Builder $query, DateTimeInterface $now): Builder
    {
        return $query->where('is_promo', true)
            ->whereRaw("TIMESTAMP(promo_start_date, COALESCE(promo_start_time, '00:00:00')) > ?", [$now])
            ->whereRaw("TIMESTAMP(promo_end_date, COALESCE(promo_end_time, '23:59:59')) > ?", [$now]);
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
