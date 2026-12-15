
@php
    $promoAktif = false;
    $diskon = 0;

    if (
        $product->is_promo &&
        $product->harga_promo &&
        $product->harga_promo < $product->harga &&
        $product->promo_start_date &&
        $product->promo_end_date
    ) {
        $mulaiPromo = \Carbon\Carbon::parse(
            $product->promo_start_date->format('Y-m-d') . ' ' .
            ($product->promo_start_time ?? '00:00:00')
        );

        $akhirPromo = \Carbon\Carbon::parse(
            $product->promo_end_date->format('Y-m-d') . ' ' .
            ($product->promo_end_time ?? '23:59:59')
        );

        $promoAktif = now()->between($mulaiPromo, $akhirPromo);

        if ($promoAktif) {
            $diskon = round(
                (($product->harga - $product->harga_promo) / $product->harga) * 100
            );
        }
    }
@endphp

<div class="bg-white rounded-xl shadow-sm border overflow-hidden hover:shadow-md transition">

    {{-- IMAGE --}}
    <div class="relative">
        @if($product->gambar)
            <img src="{{ asset('storage/'.$product->gambar) }}"
                 class="w-full h-44 object-cover">
        @else
            <div class="w-full h-44 bg-gray-100 flex items-center justify-center text-gray-400">
                Tidak ada gambar
            </div>
        @endif

        @if($promoAktif)
            <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                SEDANG PROMO
            </span>
        @endif
    </div>

    {{-- CONTENT --}}
    <div class="p-4 space-y-1">

        <h3 class="font-semibold text-sm line-clamp-1">
            {{ $product->nama_produk }}
        </h3>

        <p class="text-xs text-gray-500">{{ $product->category?->nama_kategori ?? 'Belum dikategorikan' }}</p>

        <p class="text-xs text-gray-500">
            UMKM: {{ $product->user->name }}
        </p>

        {{-- ALAMAT UMKM --}}
        <p class="text-xs text-gray-400 flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">location_on</span>
            {{ \Illuminate\Support\Str::limit(
                optional($product->user->umkmProfile)->alamat_usaha ?? 'Alamat belum diisi',
                35
            ) }}
        </p>

        {{-- HARGA --}}
        @if($promoAktif)
            <div class="pt-1">
                <p class="text-xs text-gray-400 line-through">
                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                </p>

                <div class="flex items-center gap-2 flex-wrap">
                    <p class="text-red-600 font-bold text-sm">
                        Rp {{ number_format($product->harga_promo, 0, ',', '.') }}
                    </p>

                    <span class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-1 rounded">
                        DISKON {{ $diskon }}%
                    </span>
                </div>
            </div>
        @else
            <p class="text-primary font-bold text-sm pt-1">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>
        @endif

        <p class="text-xs text-gray-600 line-clamp-2">
            {{ $product->deskripsi }}
        </p>
    </div>

    {{-- ACTION --}}
    <div class="p-4 pt-0">
        <a href="{{ route('mahasiswa.produk.show', $product->id) }}"
           class="block text-center bg-primary text-white text-sm py-2 rounded-lg hover:bg-primary/90">
            Lihat Detail
        </a>
    </div>

</div>
