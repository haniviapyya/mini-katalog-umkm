@extends('layouts.admin')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Daftar Produk</h1>
        <a href="{{ route('admin.items.create') }}">+ Tambah Produk</a>
    </div>

    @if (session('success'))
        <div style="padding: 10px; background: #d1fae5; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table width="100%" border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Tag</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $items->firstItem() + $loop->index }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>
                        @forelse ($item->tags as $tag)
                            {{ $tag->name }}@if (!$loop->last), @endif
                        @empty
                            -
                        @endforelse
                    </td>
                    <td>
                        <a href="{{ route('admin.items.show', $item) }}">Detail</a>
                        <a href="{{ route('admin.items.edit', $item) }}">Edit</a>

                        <form action="{{ route('admin.items.destroy', $item) }}"
                              method="POST"
                              style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $items->links() }}
    </div>
</div>
@endsection