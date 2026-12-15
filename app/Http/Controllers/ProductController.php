<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar produk UMKM
     */
    public function index()
    {
        $products = Product::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('dashboard.umkm.products.index', compact('products'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        return view('dashboard.umkm.products.edit', [
            'product' => new Product,
            'categories' => ProductCategory::orderBy('nama_kategori')->get(),
        ]);
    }

    /**
     * Validasi periode promo
     */
    private function validatePromoPeriod(Request $request)
    {
        $request->validate([
            'is_promo' => 'nullable|boolean',
            'promo_start_date' => 'required_if:is_promo,1|nullable|date',
            'promo_end_date' => 'required_if:is_promo,1|nullable|date|after_or_equal:promo_start_date',
            'promo_start_time' => 'required_if:is_promo,1|nullable|date_format:H:i',
            'promo_end_time' => 'required_if:is_promo,1|nullable|date_format:H:i',
        ], [
            'promo_start_date.required_if' => 'Tanggal mulai promo wajib diisi.',
            'promo_end_date.required_if' => 'Tanggal berakhir promo wajib diisi.',
            'promo_start_time.required_if' => 'Jam mulai promo wajib diisi.',
            'promo_end_time.required_if' => 'Jam berakhir promo wajib diisi.',
            'promo_end_date.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ]);

        if ($request->boolean('is_promo')) {
            $start = Carbon::parse(
                $request->promo_start_date . ' ' . $request->promo_start_time
            );

            $end = Carbon::parse(
                $request->promo_end_date . ' ' . $request->promo_end_time
            );

            if ($end->lessThanOrEqualTo($start)) {
                throw ValidationException::withMessages([
                    'promo_end_time' => 'Waktu berakhir promo harus setelah waktu mulai promo.',
                ]);
            }
        }
    }

    /**
     * Validasi harga promo
     */
    private function validatePromoPrice(Request $request)
    {
        $request->validate([
            'harga_promo' => 'required_if:is_promo,1|nullable|numeric|min:1',
        ], [
            'harga_promo.required_if' => 'Harga promo wajib diisi jika promo diaktifkan.',
            'harga_promo.numeric' => 'Harga promo harus berupa angka.',
            'harga_promo.min' => 'Harga promo harus lebih dari 0.',
        ]);

        if ($request->boolean('is_promo')) {
            if ((float) $request->harga_promo >= (float) $request->harga) {
                throw ValidationException::withMessages([
                    'harga_promo' => 'Harga promo harus lebih rendah dari harga normal.',
                ]);
            }
        }
    }

    /**
     * Simpan produk baru + otomatis posting ke forum
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'product_category_id' => 'nullable|integer|exists:product_categories,id',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:1',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $this->validatePromoPeriod($request);
        $this->validatePromoPrice($request);

        $data = $request->only([
            'nama_produk',
            'product_category_id',
            'deskripsi',
            'stok',
            'harga',
        ]);

        $data['harga'] = (int) $request->input('harga');
        $data['user_id'] = Auth::id();
        $data['status'] = 'aktif';
        $data['is_promo'] = $request->boolean('is_promo');

        if ($data['is_promo']) {
            $data['harga_promo'] = (int) $request->input('harga_promo');
            $data['promo_start_date'] = $request->input('promo_start_date');
            $data['promo_end_date'] = $request->input('promo_end_date');
            $data['promo_start_time'] = $request->input('promo_start_time');
            $data['promo_end_time'] = $request->input('promo_end_time');
        } else {
            $data['harga_promo'] = null;
            $data['promo_start_date'] = null;
            $data['promo_end_date'] = null;
            $data['promo_start_time'] = null;
            $data['promo_end_time'] = null;
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }

        $product = Product::create($data);

        $isiHarga = $product->is_promo
            ? "Harga normal: Rp " . number_format($product->harga, 0, ',', '.') .
              "\nHarga promo: Rp " . number_format($product->harga_promo, 0, ',', '.')
            : "Harga: Rp " . number_format($product->harga, 0, ',', '.');

        ForumPost::create([
            'user_id' => Auth::id(),
            'title' => $product->nama_produk,
            'content' =>
                "📢 *Produk Baru UMKM*\n\n" .
                $product->nama_produk . "\n" .
                $isiHarga . "\n" .
                "Stok: " . $product->stok . "\n\n" .
                $product->deskripsi,
            'image' => $product->gambar ?? null,
            'type' => 'promosi',
            'category' => 'produk',
        ]);

        return redirect()
            ->route('umkm.products.index')
            ->with('success', 'Produk berhasil ditambahkan & diposting ke forum');
    }

    /**
     * Form edit produk
     */
    public function edit(Product $product)
    {
        abort_if($product->user_id !== Auth::id(), 403);

        return view('dashboard.umkm.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::orderBy('nama_kategori')->get(),
        ]);
    }

    /**
     * Update produk
     */
    public function update(Request $request, Product $product)
    {
        abort_if($product->user_id !== Auth::id(), 403);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'product_category_id' => 'nullable|integer|exists:product_categories,id',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:1',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $this->validatePromoPeriod($request);
        $this->validatePromoPrice($request);

        $data = $request->only([
            'nama_produk',
            'product_category_id',
            'deskripsi',
            'harga',
            'stok',
            'status',
        ]);

        $data['harga'] = (int) $request->input('harga');
        $data['is_promo'] = $request->boolean('is_promo');

        if ($data['is_promo']) {
            $data['harga_promo'] = (int) $request->input('harga_promo');
            $data['promo_start_date'] = $request->input('promo_start_date');
            $data['promo_end_date'] = $request->input('promo_end_date');
            $data['promo_start_time'] = $request->input('promo_start_time');
            $data['promo_end_time'] = $request->input('promo_end_time');
        } else {
            $data['harga_promo'] = null;
            $data['promo_start_date'] = null;
            $data['promo_end_date'] = null;
            $data['promo_start_time'] = null;
            $data['promo_end_time'] = null;
        }

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('umkm.products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Hapus produk
     */
    public function destroy(Product $product)
    {
        abort_if($product->user_id !== Auth::id(), 403);

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()
            ->route('umkm.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
