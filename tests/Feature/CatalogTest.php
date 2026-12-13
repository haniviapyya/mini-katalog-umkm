<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    // 1. Menguji halaman utama katalog
    public function test_pengunjung_dapat_membuka_halaman_katalog(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewHas('items');
        $response->assertViewHas('categories');
    }

    // 2. Menguji fitur pencarian produk
    public function test_pengunjung_dapat_mencari_produk(): void
    {
        $response = $this->get('/?search=Keripik');

        $response->assertStatus(200);
        $response->assertViewHas('items');
    }

    // 3. Menguji filter kategori
    public function test_pengunjung_dapat_memfilter_produk_berdasarkan_kategori(): void
    {
        $response = $this->get('/?category=makanan');

        $response->assertStatus(200);
        $response->assertViewHas('items');
    }

    // 4. Menguji pengurutan produk berdasarkan harga
    public function test_pengunjung_dapat_mengurutkan_produk(): void
    {
        $response = $this->get('/?sort=price_low');

        $response->assertStatus(200);
        $response->assertViewHas('items');
    }

    // 5. Menguji halaman kontak
    public function test_pengunjung_dapat_membuka_halaman_kontak(): void
    {
        $response = $this->get('/kontak');

        $response->assertStatus(200);
    }

    // 6. Menguji validasi formulir kontak
    public function test_formulir_kontak_menolak_data_kosong(): void
    {
        $response = $this->post('/kontak', []);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'subject',
            'message',
        ]);
    }

    // 7. Menguji REST API daftar produk
    public function test_api_dapat_menampilkan_daftar_produk(): void
    {
        $response = $this->getJson('/api/items');

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
    }

    // 8. Menguji perlindungan halaman admin
    public function test_pengunjung_tidak_dapat_mengakses_dashboard_admin(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }
}