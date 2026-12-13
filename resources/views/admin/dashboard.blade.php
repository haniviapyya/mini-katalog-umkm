@extends('layouts.admin')

@section('title', 'Dashboard Admin - Mini Katalog UMKM')

@section('content')

<style>
    .dashboard-page h1 {
        margin-top: 0;
        margin-bottom: 10px;
        color: #26332b;
    }

    .dashboard-page .welcome {
        margin-bottom: 25px;
        color: #666;
    }

    .dashboard-page .cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin: 25px 0;
    }

    .dashboard-page .card {
        padding: 22px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    }

    .dashboard-page .card h3 {
        margin-top: 0;
        color: #666;
        font-size: 15px;
    }

    .dashboard-page .number {
        font-size: 30px;
        font-weight: bold;
        color: #1f653e;
    }

    .dashboard-page .latest {
        margin-top: 20px;
    }

    .dashboard-page .latest h2 {
        color: #26332b;
    }

    @media (max-width: 900px) {
        .dashboard-page .cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 500px) {
        .dashboard-page .cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-page">

    <h1>Dashboard Admin</h1>

    <p class="welcome">
        Selamat datang, {{ auth()->user()->name }}!
    </p>

    <div class="cards">

        <div class="card">
            <h3>Total Produk</h3>
            <div class="number">{{ $totalItems }}</div>
        </div>

        <div class="card">
            <h3>Total Kategori</h3>
            <div class="number">{{ $totalCategories }}</div>
        </div>

        <div class="card">
            <h3>Total Tag</h3>
            <div class="number">{{ $totalTags }}</div>
        </div>

        <div class="card">
            <h3>Pesan Belum Dibaca</h3>
            <div class="number">{{ $unreadMessages }}</div>
        </div>

    </div>

    <div class="card latest">

        <h3>Produk Terbaru</h3>

        @if ($latestItem)
            <h2>{{ $latestItem->name }}</h2>

            <p>
                Harga:
                Rp {{ number_format($latestItem->price, 0, ',', '.') }}
            </p>

            <p>{{ $latestItem->description }}</p>
        @else
            <p>Belum ada produk.</p>
        @endif

    </div>

</div>

@endsection