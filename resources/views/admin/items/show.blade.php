@extends('layouts.admin')

@section('content')
    <h1>Detail Produk</h1>

    <a href="{{ route('admin.items.index') }}">Kembali ke Daftar Produk</a>

    <hr>

    <h3>{{ $item->name }}</h3>

    <p><strong>Kategori:</strong> {{ $item->category->name }}</p>
    <p><strong>Harga:</strong> Rp{{ number_format($item->price, 0, ',', '.') }}</p>
    <p><strong>Deskripsi:</strong> {{ $item->description }}</p>

    <hr>

    <h2>Galeri Produk</h2>

    @if ($item->images->isEmpty())
        <p>Belum ada foto galeri.</p>
    @else
        @foreach ($item->images as $image)
            <div style="display: inline-block; margin: 10px;">
                <img src="{{ asset('storage/' . $image->image_path) }}"
                     width="150" alt="Foto galeri produk">

                <form action="{{ route('admin.items.images.destroy', [$item, $image]) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        onclick="return confirm('Yakin ingin menghapus foto ini?')">
                        Hapus Foto
                    </button>
                </form>
            </div>
        @endforeach
    @endif

    <hr>

    <h3>Tambah Foto Galeri</h3>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.items.images.store', $item) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <label>Pilih Foto (bisa lebih dari satu)</label><br>

        <input type="file" name="images[]" accept="image/*" multiple required>

        <br><br>

        <button type="submit">Tambah Foto</button>
    </form>
@endsection