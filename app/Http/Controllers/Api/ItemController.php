<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ItemController extends Controller
{
    // Menampilkan daftar produk dengan cache
    public function index(Request $request)
    {
        $page = $request->input('page', 1);

        $items = Cache::remember(
            'api.items.v' . Cache::get('api.items.version', 1) . '.page.' . $page,
            now()->addMinutes(10),
            function () {
                return Item::with(['category', 'tags', 'images'])
                    ->latest()
                    ->paginate(10);
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil.',
            'data' => $items
        ], 200);
    }

    // Menampilkan detail produk dengan cache
    public function show(Item $item)
    {
        $cachedItem = Cache::remember(
            'api.items.detail.' . $item->id,
            now()->addMinutes(10),
            function () use ($item) {
                return $item->load(['category', 'tags', 'images']);
            }
        );

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data' => $cachedItem
        ], 200);
    }
}