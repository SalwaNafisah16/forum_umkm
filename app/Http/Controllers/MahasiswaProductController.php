<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class MahasiswaProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'kategori']);
        $validator = Validator::make($filters, [
            'q' => ['sometimes', 'required', 'string', 'max:255'],
            'kategori' => ['nullable', 'integer', 'exists:product_categories,id'],
        ], [
            'q.required' => 'Kata kunci harus diisi.',
            'kategori.exists' => 'Kategori produk tidak tersedia.',
        ]);

        $errors = $validator->errors();
        $keyword = $errors->has('q') ? null : ($filters['q'] ?? null);
        $categoryId = $errors->has('kategori') ? null : ($filters['kategori'] ?? null);

        $products = Product::active()
            ->with(['user.umkmProfile', 'category'])
            ->when($keyword !== null, function ($query) use ($keyword) {
                // Escape LIKE wildcards so the input is searched as literal text.
                $pattern = '%'.strtr($keyword, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';

                $query->whereRaw("nama_produk LIKE ? ESCAPE '!'", [$pattern]);
            })
            ->when($categoryId !== null, fn ($query) => $query->where('product_category_id', $categoryId))
            ->latest()
            ->orderByDesc('id')
            ->paginate(9)
            ->appends(array_filter(['q' => $keyword, 'kategori' => $categoryId], fn ($value) => $value !== null));

        $categories = ProductCategory::orderBy('nama_kategori')->get();

        return view('dashboard.mahasiswa.produk', compact('products', 'categories', 'keyword', 'categoryId', 'errors'));
    }

    public function show(string $product): View
    {
        $product = Product::active()
            ->with(['user.umkmProfile', 'category'])
            ->find($product);

        abort_if($product === null, 404, 'Detail produk tidak tersedia.');

        return view('dashboard.mahasiswa.detail', compact('product'));
    }

    public function promo(): View
    {
        $products = Product::active()->currentPromotion(now())
            ->with(['user.umkmProfile', 'category'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(9);

        return view('dashboard.mahasiswa.produk-promo', compact('products'));
    }
}
