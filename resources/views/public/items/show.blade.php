@extends('layouts.public')

@section('title', $item->name . ' - Mini Katalog UMKM')

@section('content')

<style>
    .detail-container {
        max-width: 1100px;
        margin: auto;
    }

    .back-link {
        display: inline-block;
        color: #1f653e;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 25px;
    }

    .detail-card {
        background: white;
        padding: 30px;
        border-radius: 14px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 35px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    }

    .main-image {
        width: 100%;
        height: 380px;
        object-fit: cover;
        border-radius: 10px;
        background: #eaf0eb;
    }

    .image-placeholder {
        height: 380px;
        background: #eaf0eb;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #718078;
    }

    .gallery-title {
        margin: 20px 0 12px;
        color: #26332b;
        font-size: 16px;
    }

    .gallery {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .gallery img {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e4ebe5;
    }

    .detail-category {
        color: #1f653e;
        font-size: 13px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .detail-info h1 {
        font-size: 30px;
        margin: 12px 0;
        color: #26332b;
    }

    .detail-price {
        color: #1f653e;
        font-size: 27px;
        font-weight: bold;
        margin: 20px 0;
    }

    .detail-description {
        color: #68766d;
        line-height: 1.8;
        white-space: pre-wrap;
    }

    .tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 20px;
    }

    .tag-item {
        background: #eaf3ed;
        color: #245c3b;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
    }

    .featured-label {
        display: inline-block;
        background: #fff0d2;
        color: #936000;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-top: 15px;
    }

    @media (max-width: 750px) {
        .detail-card {
            grid-template-columns: 1fr;
            padding: 20px;
        }

        .main-image,
        .image-placeholder {
            height: 280px;
        }

        .detail-info h1 {
            font-size: 24px;
        }
    }
</style>

<div class="detail-container">

    <a href="{{ route('public.items.index') }}" class="back-link">
        &larr; Kembali ke Katalog
    </a>

    <div class="detail-card">

        <div class="detail-images">
            
            {{-- Foto utama produk --}}
            @if($item->thumbnail)
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($item->thumbnail) }}"
                    alt="{{ $item->name }}"
                    class="main-image"
                >
            @elseif($item->images->isNotEmpty())
                <img
                    src="{{ \Illuminate\Support\Facades\Storage::url($item->images->first()->image_path) }}"
                    alt="{{ $item->name }}"
                    class="main-image"
                >
            @else
                <div class="image-placeholder">
                    Belum ada gambar produk
                </div>
            @endif

            {{-- Galeri foto tambahan --}}
            <h3 class="gallery-title">Galeri Produk</h3>

            <div class="gallery">
                @forelse($item->images as $image)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                        alt="Foto {{ $item->name }}"
                        loading="lazy"
                    >
                @empty
                    <p>Belum ada foto tambahan.</p>
                @endforelse
            </div>

        </div>

        <div class="detail-info">

            <span class="detail-category">
                {{ $item->category->name ?? 'Tanpa Kategori' }}
            </span>

            <h1>{{ $item->name }}</h1>

            @if($item->is_featured)
                <span class="featured-label">
                    Produk Unggulan
                </span>
            @endif

            <div class="detail-price">
                Rp{{ number_format((float) $item->price, 0, ',', '.') }}
            </div>

            <h3>Deskripsi Produk</h3>

            <p class="detail-description">
                {{ $item->description ?: 'Belum ada deskripsi produk.' }}
            </p>

            <h3>Tag Produk</h3>

            <div class="tag-list">
                @forelse($item->tags as $tag)
                    <span class="tag-item">
                        {{ $tag->name }}
                    </span>
                @empty
                    <span>Belum ada tag produk.</span>
                @endforelse
            </div>

        </div>

    </div>

</div>

@endsection