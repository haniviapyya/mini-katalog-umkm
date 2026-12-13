@extends('layouts.admin')

@section('content')
    <h1>Edit Produk</h1>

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

    <form action="{{ route('admin.items.update', $item) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div>
            <label>Nama Produk</label><br>
            <input type="text" name="name"
                   value="{{ old('name', $item->name) }}" required>
        </div>

        <br>

        <div>
            <label>Slug</label><br>
            <input type="text" name="slug"
                   value="{{ old('slug', $item->slug) }}" required>
        </div>

        <br>

        <div>
            <label>Kategori</label><br>
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label>Deskripsi</label><br>
            <textarea name="description" required>{{ old('description', $item->description) }}</textarea>
        </div>

        <br>

        <div>
            <label>Harga</label><br>
            <input type="number" name="price"
                   value="{{ old('price', $item->price) }}" min="0" required>
        </div>

        <br>

        <div>
            <label>Thumbnail Saat Ini</label><br>
            @if ($item->thumbnail)
                <img src="{{ asset('storage/' . $item->thumbnail) }}"
                     width="120" alt="Thumbnail produk">
            @else
                <p>Belum ada thumbnail.</p>
            @endif
        </div>

        <div>
            <label>Ganti Thumbnail</label><br>
            <input type="file" name="thumbnail" accept="image/*">
        </div>

        <br>

        <div>
            <label>Tag Produk</label><br>
            @foreach ($tags as $tag)
                <label>
                    <input type="checkbox" name="tags[]"
                           value="{{ $tag->id }}"
                           {{ in_array($tag->id, old('tags', $item->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                    {{ $tag->name }}
                </label><br>
            @endforeach
        </div>

        <br>

        <div>
            <label>
                <input type="checkbox" name="is_featured" value="1"
                    {{ old('is_featured', $item->is_featured) ? 'checked' : '' }}>
                Jadikan Produk Unggulan
            </label>
        </div>

        <br>

        <button type="submit">Simpan Perubahan</button>
    </form>
@endsection