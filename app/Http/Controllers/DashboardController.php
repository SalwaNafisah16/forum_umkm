<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Dashboard Mahasiswa
     */
    public function mahasiswa()
    {
        $posts = ForumPost::with([
            'user',
            'likes',
            'saves',
            'comments.user',
            'comments.replies.user',
        ])
        ->latest()
        ->get();

        // Waktu sekarang berdasarkan zona waktu Asia/Jakarta
        $now = now()->format('Y-m-d H:i:s');

        // PROMO HARI INI: promo yang sedang berlangsung
        $productsPromo = Product::with('user')
            ->where('is_promo', true)
            ->where('status', 'aktif')
            ->whereNotNull('promo_start_date')
            ->whereNotNull('promo_end_date')
            ->whereRaw(
                "TIMESTAMP(promo_start_date, COALESCE(promo_start_time, '00:00:00')) <= ?",
                [$now]
            )
            ->whereRaw(
                "TIMESTAMP(promo_end_date, COALESCE(promo_end_time, '23:59:59')) >= ?",
                [$now]
            )
            ->latest()
            ->get();

        // SURPRISE PROMO: promo yang belum dimulai
        $productsSurprise = Product::with('user')
            ->where('is_promo', true)
            ->where('status', 'aktif')
            ->whereNotNull('promo_start_date')
            ->whereNotNull('promo_end_date')
            ->whereRaw(
                "TIMESTAMP(promo_start_date, COALESCE(promo_start_time, '00:00:00')) > ?",
                [$now]
            )
            ->whereRaw(
                "TIMESTAMP(promo_end_date, COALESCE(promo_end_time, '23:59:59')) > ?",
                [$now]
            )
            ->orderBy('promo_start_date')
            ->orderBy('promo_start_time')
            ->get();

        return view('dashboard.mahasiswa.index', compact(
            'posts',
            'productsPromo',
            'productsSurprise'
        ));
    }

    /**
     * Dashboard UMKM
     */
    public function umkm()
    {
        $posts = ForumPost::with(['likes', 'comments'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $products = Product::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard.umkm.index', compact(
            'posts',
            'products'
        ));
    }
}
