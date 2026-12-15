@extends('layouts.mahasiswa')

@section('title', 'Katalog Produk UMKM')

@section('content')

<div class="bg-white rounded-xl p-6 mb-6 border">
    <h1 class="text-xl font-bold">Katalog Produk UMKM</h1>
    <p class="text-sm text-gray-500">
        Temukan produk terbaik dari UMKM mitra Tel-U
    </p>

    <form action="{{ route('mahasiswa.produk') }}" method="GET" class="mt-4 space-y-3">
        <div class="flex flex-wrap items-end gap-3">
            <div class="flex-1 basis-48">
                <label for="kata-kunci" class="block text-sm font-medium mb-1">Nama produk</label>
                <input id="kata-kunci" name="q" value="{{ $keyword }}" type="search" required maxlength="255"
                       class="w-full rounded-lg border-gray-300" placeholder="Cari nama produk">
            </div>
            @if($categoryId)
                <input type="hidden" name="kategori" value="{{ $categoryId }}">
            @endif
            <button class="bg-primary text-white rounded-lg px-4 py-2 font-semibold">Cari Produk</button>
        </div>
        @foreach($errors->all() as $message)
            <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
        @endforeach
    </form>

    <nav aria-label="Kategori produk" class="mt-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('mahasiswa.produk', $keyword !== null ? ['q' => $keyword] : []) }}"
           @if(!$categoryId) aria-current="page" @endif
           class="rounded-full border px-3 py-1 {{ !$categoryId ? 'bg-primary text-white' : 'text-gray-700' }}">Semua</a>
        @foreach($categories as $category)
            <a href="{{ route('mahasiswa.produk', array_filter(['kategori' => $category->id, 'q' => $keyword], fn ($value) => $value !== null)) }}"
               @if($categoryId == $category->id) aria-current="page" @endif
               class="rounded-full border px-3 py-1 {{ $categoryId == $category->id ? 'bg-primary text-white' : 'text-gray-700' }}">
                {{ $category->nama_kategori }}
            </a>
        @endforeach
    </nav>

    @if($keyword !== null)
        <p class="mt-3 text-sm">Hasil untuk <strong>{{ $keyword }}</strong>
            <a class="ml-2 text-primary underline" href="{{ route('mahasiswa.produk', $categoryId ? ['kategori' => $categoryId] : []) }}">Hapus pencarian</a>
        </p>
    @endif
</div>

{{-- GRID PRODUK --}}
@if($products->count())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($products as $product)
            @include('partials.mahasiswa.product-card', [
                'product' => $product
            ])
        @endforeach
    </div>

    {{-- PAGINATION --}}
    <div class="mt-8">
        {{ $products->links('pagination::tailwind') }}
    </div>
@else
    <div class="bg-white rounded-xl border p-8 text-center text-gray-500">
        @if($keyword !== null)
            Produk yang dicari tidak ditemukan.
        @elseif($categoryId)
            Belum ada produk pada kategori ini.
        @else
            Belum ada produk UMKM tersedia.
        @endif
    </div>
@endif

@endsection
