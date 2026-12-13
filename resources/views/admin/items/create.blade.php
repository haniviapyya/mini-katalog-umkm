@extends('layouts.admin')

@section('content')
    <h1>Tambah Produk</h1>

    <a href="{{ route('admin.items.index') }}">Kembali</a>

    @if ($errors->any())
        <div style="color: red; margin: 15px 0;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label>Nama Produk</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <br>

        <div>
            <label>Slug</label><br>
            <input type="text" name="slug" value="{{ old('slug') }}" required>
        </div>

        <br>

        <div>
            <label>Kategori</label><br>
            <select name="category_id" required>
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="description" required>{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label>Harga</label><br>
            <input type="number" name="price" value="{{ old('price') }}" min="0" required>
        </div>

        <br>

        <div>
            <label>Thumbnail Produk</label><br>
            <input type="file" name="thumbnail" accept="image/*">
        </div>

        <br>

        <div>
            <label>Tag Produk</label><br>
            @foreach ($tags as $tag)
                <label>
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                    {{ $tag->name }}
                </label><br>
            @endforeach
        </div>

        <br>

        <div>
            <label>
                <input type="checkbox" name="is_featured" value="1">
                Jadikan Produk Unggulan
            </label>
        </div>

        <br>

        <button type="submit">Simpan Produk</button>
    </form>
@endsection