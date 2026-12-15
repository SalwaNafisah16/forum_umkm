
@extends('layouts.mahasiswa')

@section('title', $product->nama_produk.' | Detail Produk')

@section('content')

@php
    $profile = $product->user?->umkmProfile;
    $address = $profile?->alamat_usaha ?: $profile?->alamat;
    $contact = trim($profile?->no_hp_usaha ?? '');
    $latitude = $profile?->latitude;
    $longitude = $profile?->longitude;
    $mapUrl = is_numeric($latitude) && abs((float) $latitude) <= 90
        && is_numeric($longitude) && abs((float) $longitude) <= 180
        ? 'https://www.google.com/maps?q='.rawurlencode($latitude.','.$longitude)
        : null;
    $promoStatus = null;
    $promoMulai = null;
    $promoBerakhir = null;
    $diskon = 0;

    if (
        $product->is_promo &&
        $product->promo_start_date &&
        $product->promo_end_date
    ) {
        $promoMulai = \Carbon\Carbon::parse(
            $product->promo_start_date->format('Y-m-d') . ' ' .
            ($product->promo_start_time ?? '00:00:00')
        );

        $promoBerakhir = \Carbon\Carbon::parse(
            $product->promo_end_date->format('Y-m-d') . ' ' .
            ($product->promo_end_time ?? '23:59:59')
        );

        $sekarang = now();

        if ($sekarang->lt($promoMulai)) {
            $promoStatus = 'mendatang';
        } elseif ($sekarang->lte($promoBerakhir)) {
            $promoStatus = 'aktif';
        } else {
            $promoStatus = 'berakhir';
        }
    }

    if (
        $promoStatus === 'aktif' &&
        $product->harga_promo &&
        $product->harga > 0 &&
        $product->harga_promo < $product->harga
    ) {
        $diskon = round(
            (($product->harga - $product->harga_promo) / $product->harga) * 100
        );
    }
@endphp

<div class="bg-white rounded-xl border shadow-sm overflow-hidden">

    {{-- GAMBAR PRODUK --}}
    <div class="w-full h-[320px] bg-gray-100">
        @if($product->gambar)
            <img src="{{ asset('storage/'.$product->gambar) }}"
                 alt="{{ $product->nama_produk }}"
                 class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                Tidak ada gambar
            </div>
        @endif
    </div>

    {{-- KONTEN PRODUK --}}
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                {{ $product->nama_produk }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                UMKM:
                <span class="font-semibold">
                    {{ $product->user->name ?? '-' }}
                </span>
            </p>

            <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
                <span class="material-symbols-outlined text-[18px]">
                    location_on
                </span>
                {{ $address ?: 'Alamat belum diisi' }}
            </p>
        </div>

        {{-- HARGA DAN STATUS --}}
        <div class="flex flex-wrap gap-6 items-center">

            <div>
                @if($diskon > 0)

                    {{-- HARGA NORMAL DICORET --}}
                    <p class="text-sm text-gray-500 line-through">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </p>

                    {{-- HARGA PROMO --}}
                    <p class="text-3xl font-extrabold text-red-600">
                        Rp {{ number_format($product->harga_promo, 0, ',', '.') }}
                    </p>

                    {{-- LABEL DISKON --}}
                    <span class="inline-block mt-2 px-3 py-1 rounded-full bg-red-100 text-red-600 text-xs font-bold">
                        DISKON {{ $diskon }}%
                    </span>

                @else

                    {{-- HARGA NORMAL --}}
                    <p class="text-3xl font-extrabold text-primary">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </p>

                    {{-- INFORMASI HARGA PROMO MENDATANG --}}
                    @if(
                        $promoStatus === 'mendatang' &&
                        $product->harga_promo &&
                        $product->harga_promo < $product->harga
                    )
                        <p class="text-sm text-gray-600 mt-1">
                            Harga promo mulai:
                            <span class="font-bold text-red-600">
                                Rp {{ number_format($product->harga_promo, 0, ',', '.') }}
                            </span>
                        </p>
                    @endif

                @endif
            </div>

            {{-- STATUS PRODUK --}}
            <span class="px-3 py-1 text-xs rounded-full
                {{ $product->status === 'aktif'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-gray-100 text-gray-600' }}">
                {{ ucfirst($product->status) }}
            </span>

            {{-- STOK --}}
            <p class="text-sm text-gray-600">
                Stok: <b>{{ $product->stok }}</b>
            </p>

        </div>

        {{-- INFORMASI PROMOSI --}}
        @if($promoStatus)

            <div class="border rounded-xl p-5
                {{ $promoStatus === 'berakhir'
                    ? 'bg-gray-50 border-gray-200'
                    : 'bg-red-50 border-red-200' }}">

                <div class="flex flex-wrap items-center gap-2 mb-3">

                    <span class="text-xl">
                        {{ $promoStatus === 'aktif' ? '🔥' : ($promoStatus === 'mendatang' ? '🎁' : '📢') }}
                    </span>

                    <h3 class="font-bold
                        {{ $promoStatus === 'berakhir' ? 'text-gray-700' : 'text-red-700' }}">
                        Informasi Promosi
                    </h3>

                    <span class="ml-auto text-xs font-bold px-3 py-1 rounded-full
                        {{ $promoStatus === 'berakhir'
                            ? 'bg-gray-500 text-white'
                            : 'bg-red-600 text-white' }}">

                        {{ $promoStatus === 'aktif'
                            ? 'PROMO AKTIF'
                            : ($promoStatus === 'mendatang'
                                ? 'PROMO MENDATANG'
                                : 'PROMO BERAKHIR') }}

                    </span>
                </div>

                <p class="text-sm text-gray-600 mb-4">
                    @if($promoStatus === 'aktif')
                        Promo sedang berlangsung. Segera manfaatkan penawaran ini!
                    @elseif($promoStatus === 'mendatang')
                        Siapkan dirimu! Promo ini akan segera dimulai.
                    @else
                        Periode promosi produk ini telah berakhir.
                    @endif
                </p>

                <div class="grid sm:grid-cols-2 gap-3">

                    {{-- TANGGAL MULAI --}}
                    <div class="bg-white rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-2">
                            🗓️ Tanggal Mulai
                        </p>

                        <p class="font-bold text-gray-800">
                            {{ $promoMulai->format('d-m-Y') }}
                        </p>

                        <p class="text-sm text-gray-600 mt-1">
                            Pukul {{ $promoMulai->format('H:i') }} WIB
                        </p>
                    </div>

                    {{-- TANGGAL BERAKHIR --}}
                    <div class="bg-white rounded-lg p-4">
                        <p class="text-xs text-gray-500 mb-2">
                            🗓️ Tanggal Berakhir
                        </p>

                        <p class="font-bold text-gray-800">
                            {{ $promoBerakhir->format('d-m-Y') }}
                        </p>

                        <p class="text-sm text-gray-600 mt-1">
                            Pukul {{ $promoBerakhir->format('H:i') }} WIB
                        </p>
                    </div>

                </div>

                {{-- PESAN PROMO MENDATANG --}}
                @if($promoStatus === 'mendatang')
                    <div class="mt-4 bg-white rounded-lg p-3">
                        <p class="text-sm text-red-700 font-semibold">
                            🎁 Jangan lewatkan promo ini!
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            Promo akan tersedia mulai
                            {{ $promoMulai->format('d-m-Y') }}
                            pukul {{ $promoMulai->format('H:i') }} WIB.
                        </p>
                    </div>
                @endif

            </div>

        @endif

        {{-- DESKRIPSI PRODUK --}}
        <div>
            <h3 class="font-semibold mb-2">Deskripsi Produk</h3>

            <p class="text-sm text-gray-700 leading-relaxed">
                {{ $product->deskripsi ?? 'Tidak ada deskripsi.' }}
            </p>
        </div>

        {{-- INFORMASI UMKM --}}
        <div class="bg-gray-50 rounded-lg p-4 text-sm space-y-2">

            <h4 class="font-semibold text-gray-800">
                Informasi UMKM
            </h4>

            <p>
                <span class="text-gray-500">Nama Usaha:</span>
                {{ $product->user->umkmProfile->nama_usaha ?? '-' }}
            </p>

            <p>
                <span class="text-gray-500">Jenis Usaha:</span>
                {{ $product->user->umkmProfile->jenis_usaha ?? '-' }}
            </p>

            <p>
                <span class="text-gray-500">Kategori Produk:</span>
                {{ $product->category?->nama_kategori ?? 'Belum dikategorikan' }}
            </p>

            @if(filled($profile?->deskripsi))
                <p>{{ $profile->deskripsi }}</p>
            @endif

            <div class="flex flex-wrap gap-3 pt-2">
                <a class="text-primary underline" href="#lokasi-umkm">Lihat Lokasi UMKM</a>
                <a class="text-primary underline" href="#kontak-umkm">Lihat Kontak UMKM</a>
            </div>
        </div>

        <section id="lokasi-umkm" class="bg-gray-50 rounded-lg p-4 text-sm space-y-2 scroll-mt-24">
            <h4 class="font-semibold">Lokasi UMKM</h4>
            <p>{{ $address ?: ($mapUrl ? 'Alamat tertulis belum tersedia.' : 'Informasi lokasi UMKM belum tersedia.') }}</p>
            @if($mapUrl)
                <iframe src="{{ $mapUrl.'&output=embed' }}" title="Peta lokasi UMKM"
                        class="w-full h-64 rounded-lg border" loading="lazy"></iframe>
                <p class="text-gray-600">
                    Jika peta gagal dimuat, <a href="{{ $mapUrl }}" class="text-primary underline"
                        target="_blank" rel="noopener noreferrer">buka lokasi di Google Maps</a>.
                </p>
            @endif
        </section>

        <section id="kontak-umkm" class="bg-gray-50 rounded-lg p-4 text-sm space-y-2 scroll-mt-24">
            <h4 class="font-semibold">Kontak UMKM</h4>
            <p>{{ $contact !== '' ? 'No. HP / WhatsApp: '.$contact : 'Informasi kontak UMKM belum tersedia.' }}</p>
        </section>

        {{-- TOMBOL KEMBALI --}}
        <div class="flex gap-4 pt-4 border-t">

            <a href="{{ route('mahasiswa.produk') }}"
               class="px-5 py-2 rounded-lg border text-sm font-semibold hover:bg-gray-50">
                ← Kembali
            </a>

        </div>

    </div>
</div>

@endsection
