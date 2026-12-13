<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Public\ItemController as PublicItemController;
use App\Http\Controllers\Public\ContactController as PublicContactController;
use App\Models\Item;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Contact;

// Katalog Produk untuk Pengunjung
Route::get('/', [PublicItemController::class, 'index'])
    ->name('public.items.index');

// Detail Produk berdasarkan slug
Route::get('/produk/{item:slug}', [PublicItemController::class, 'show'])
    ->name('public.items.show');

// Kontak Pengunjung
Route::get('/kontak', function () {
    return view('public.contact');
})->name('public.contact');

Route::post('/kontak', [PublicContactController::class, 'store'])
    ->name('public.contact.store');

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman khusus admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $totalTags = Tag::count();
        $latestItem = Item::latest()->first();
        $unreadMessages = Contact::where('is_read', false)->count();

        return view('admin.dashboard', compact(
            'totalItems',
            'totalCategories',
            'totalTags',
            'latestItem',
            'unreadMessages'
        ));
    })->name('dashboard');

    // CRUD Produk
    Route::resource('items', ItemController::class);

    // Pesan Masuk / Kontak
    Route::get('/contacts', [ContactController::class, 'index'])
        ->name('contacts.index');

    Route::get('/contacts/{contact}', [ContactController::class, 'show'])
        ->name('contacts.show');

    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])
        ->name('contacts.destroy');

    // Galeri Produk
    Route::post('/items/{item}/images', [ItemController::class, 'storeImage'])
        ->name('items.images.store');

    Route::delete('/items/{item}/images/{image}', [ItemController::class, 'destroyImage'])
        ->name('items.images.destroy');
});