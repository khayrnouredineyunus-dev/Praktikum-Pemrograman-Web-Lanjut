<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class KontakTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
    }

    public function test_form_kontak_menolak_isian_kosong(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
        Queue::assertNothingPushed();
    }

    public function test_pesan_tersimpan_dan_job_masuk_antrean(): void
    {
        $this->post('/contact', $this->isian())
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contacts', ['email' => 'budi@example.com', 'is_read' => false]);
        Queue::assertPushed(SendContactNotification::class, 1);
    }

    public function test_kiriman_keempat_dalam_satu_menit_ditolak(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $this->post('/contact', $this->isian())->assertRedirect();
        }

        $this->post('/contact', $this->isian())->assertTooManyRequests();
        $this->assertDatabaseCount('contacts', 3);
    }

    public function test_pesan_ditandai_dibaca_setelah_dibuka_admin(): void
    {
        $contact = Contact::factory()->create();
        $admin   = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/contacts/'.$contact->id)->assertOk()->assertSee($contact->message);

        $this->assertTrue($contact->fresh()->is_read);
    }

    private function isian(): array
    {
        return [
            'name'    => 'Budi',
            'email'   => 'budi@example.com',
            'subject' => 'Tanya project',
            'message' => 'Saya tertarik dengan project kamu.',
        ];
    }
}
