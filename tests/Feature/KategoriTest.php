<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    public function test_mengubah_nama_kategori_menghapus_cache(): void
    {
        $kategori = Category::factory()->create(['name' => 'Mobile']);

        $this->get('/projects')->assertSee('Mobile');
        $this->assertTrue(Cache::has('portfolio.categories'));

        $kategori->update(['name' => 'Aplikasi Ponsel']);

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->get('/projects')->assertSee('Aplikasi Ponsel');
    }

    public function test_admin_mengubah_nama_kategori_tanpa_mengubah_slug(): void
    {
        $kategori = Category::factory()->create(['name' => 'Mobile', 'slug' => 'mobile']);

        $this->actingAs($this->admin())
            ->put('/admin/categories/'.$kategori->id, ['name' => 'Aplikasi Ponsel'])
            ->assertRedirect('/admin/categories')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Aplikasi Ponsel', 'slug' => 'mobile']);
    }

    public function test_nama_kategori_yang_sudah_dipakai_ditolak(): void
    {
        Category::factory()->create(['name' => 'Web']);
        $kategori = Category::factory()->create(['name' => 'Mobile']);

        $this->actingAs($this->admin())
            ->put('/admin/categories/'.$kategori->id, ['name' => 'Web'])
            ->assertSessionHasErrorsIn('kategori'.$kategori->id, ['name']);

        $this->assertSame('Mobile', $kategori->fresh()->name);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }
}
