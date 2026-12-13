@extends('layouts.public')

@section('title', 'Katalog Produk UMKM')

@section('content')

<style>
    .catalog-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .catalog-header h1 {
        color: #1f653e;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .catalog-header p {
        color: #718078;
        line-height: 1.6;
    }

    .filter-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    }

    .filter-box input,
    .filter-box select {
        width: 100%;
        padding: 12px;
        border: 1px solid #dce4de;
        border-radius: 7px;
        font-size: 14px;
    }

    .filter-button {
        background: #1f653e;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 12px 22px;
        cursor: pointer;
        font-weight: bold;
    }

    .filter-button:hover {
        background: #174c30;
    }

    .catalog-info {
        margin-bottom: 20px;
        color: #718078;
        font-size: 14px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        transition: transform 0.2s;
    }

    .product-card:hover {
        transform: translateY(-4px);
    }

    .product-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
        background: #eaf0eb;
    }

    .image-placeholder {
        height: 210px;
        background: #eaf0eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #718078;
    }

    .product-content {
        padding: 18px;
    }

    .product-category {
        color: #1f653e;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .product-content h3 {
        margin: 10px 0;
        font-size: 18px;
    }

    .product-description {
        color: #718078;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
    }

    .product-price {
        color: #1f653e;
        font-size: 18px;
        font-weight: bold;
        margin: 15px 0;
    }

    .product-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 15px;
    }

    .product-tag {
        background: #eaf3ed;
        color: #245c3b;
        font-size: 11px;
        padding: 5px 9px;
        border-radius: 20px;
    }

    .detail-button {
        display: block;
        text-align: center;
        background: #1f653e;
        color: white;
        text-decoration: none;
        padding: 11px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: bold;
    }

    .detail-button:hover {
        background: #174c30;
    }

    .empty-products {
        background: white;
        padding: 45px 20px;
        border-radius: 12px;
        text-align: center;
        color: #718078;
        grid-column: 1 / -1;
    }

    .pagination {
        margin-top: 30px;
    }

    .pagination nav > div:first-child {
        display: none;
    }

    .pagination svg {
        width: 16px !important;
        height: 16px !important;
    }

    @media (max-width: 900px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-box {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .product-grid {
            grid-template-columns: 1fr;
        }

        .filter-box {
            grid-template-columns: 1fr;
        }

        .catalog-header h1 {
            font-size: 25px;
        }
    }
</style>

<div class="catalog-header">
    <h1>Temukan Produk UMKM Lokal</h1>
    <p>
        Jelajahi berbagai produk lokal berkualitas dan dukung
        perkembangan UMKM Indonesia.
    </p>
</div>

<form action="{{ route('public.items.index') }}"
      method="GET"
      class="filter-box">

    <input
        type="text"
        name="search"
        placeholder="Cari nama produk..."
        value="{{ request('search') }}"
    >

    <select name="category">
        <option value="">Semua Kategori</option>

        @foreach($categories as $category)
            <option
                value="{{ $category->slug }}"
                {{ request('category') == $category->slug ? 'selected' : '' }}
            >
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <select name="sort">
        <option value="">Terbaru</option>
        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
            Nama A-Z
        </option>
        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
            Harga Terendah
        </option>
        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
            Harga Tertinggi
        </option>
    </select>

    <button type="submit" class="filter-button">
        Cari
    </button>
</form>

<p class="catalog-info">
    Menampilkan {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}
    dari {{ $items->total() }} produk.
</p>

<div class="product-grid">

    @forelse($items as $item)
        <div class="product-card">
            
            @php
                $imagePath = $item->thumbnail
                    ?: $item->images->first()?->image_path;
            @endphp

            @if($imagePath)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($imagePath) }}"
                    alt="{{ $item->name }}"
                    class="product-image"
                >
            @else
                <div class="image-placeholder">
                    Belum ada gambar produk
                </div>
            @endif

            <div class="product-content">

                <span class="product-category">
                    {{ $item->category->name ?? 'Tanpa Kategori' }}
                </span>

                <h3>{{ $item->name }}</h3>

                <p class="product-description">
                    {{ \Illuminate\Support\Str::limit($item->description, 85) }}
                </p>

                <div class="product-price">
                    Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                </div>

                <div class="product-tags">
                    @foreach($item->tags as $tag)
                        <span class="product-tag">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>

                <a
                    href="{{ route('public.items.show', $item->slug) }}"
                    class="detail-button"
                >
                    Lihat Detail
                </a>

            </div>
        </div>
    @empty
        <div class="empty-products">
            <h3>Produk Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci atau kategori lainnya.</p>
        </div>
    @endforelse

</div>

<div class="pagination">
    {{ $items->links() }}
</div>

@endsection