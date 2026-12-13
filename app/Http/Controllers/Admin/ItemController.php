<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Tag;
use App\Models\ItemImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
        // Membersihkan cache daftar dan detail produk
    private function clearItemCache(?int $itemId = null): void
    {
        $version = Cache::get('api.items.version', 1);

        Cache::forever('api.items.version', $version + 1);

        if ($itemId !== null) {
            Cache::forget('api.items.detail.' . $itemId);
        }
    }

    public function index()
    {
        $items = Item::with(['category', 'tags'])
            ->latest()
            ->paginate(10);

        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.items.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:items,slug'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('items', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        $item = Item::create($validated);
        $item->tags()->sync($tagIds);
        $this->clearItemCache($item->id);

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'tags', 'images']);

        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        $tags = Tag::all();

        $item->load('tags');

        return view('admin.items.edit', compact('item', 'categories', 'tags'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('items', 'slug')->ignore($item->id),
            ],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        if ($request->hasFile('thumbnail')) {
            if ($item->thumbnail) {
                Storage::disk('public')->delete($item->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('items', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        $item->update($validated);
        $item->tags()->sync($tagIds);
        $this->clearItemCache($item->id);

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if ($item->thumbnail) {
            Storage::disk('public')->delete($item->thumbnail);
        }

        $this->clearItemCache($item->id);
        $item->delete();

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function storeImage(Request $request, Item $item)
    {
        $validated = $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['required', 'image', 'max:2048'],
        ]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('items/gallery', 'public');

            $item->images()->create([
                'image_path' => $path,
            ]);
        }

        // Bersihkan cache setelah foto galeri ditambahkan
        $this->clearItemCache($item->id);

        return redirect()
            ->route('admin.items.show', $item)
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyImage(Item $item, ItemImage $image)
    {
        if ($image->item_id !== $item->id) {
            abort(404);
        }

        Storage::disk('public')->delete($image->image_path);

        $image->delete();
        $this->clearItemCache($item->id);

        return redirect()
            ->route('admin.items.show', $item)
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}