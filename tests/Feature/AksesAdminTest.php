<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AksesAdminTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('halamanLogin')]
    public function test_tamu_dialihkan_ke_login(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    #[DataProvider('halamanAdmin')]
    public function test_user_biasa_ditolak_di_halaman_admin(string $url): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get($url)->assertForbidden();
    }

    #[DataProvider('halamanAdmin')]
    public function test_admin_bisa_membuka_halaman_admin(string $url): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get($url)->assertOk();
    }

    public static function halamanLogin(): array
    {
        return [['/dashboard'], ['/projects/create'], ['/admin/contacts'], ['/admin/categories']];
    }

    public static function halamanAdmin(): array
    {
        return [['/admin/contacts'], ['/admin/categories'], ['/posts']];
    }
}
