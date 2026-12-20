<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KelolaProjectTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_tambah_project_gagal_saat_judul_kosong(): void
    {
        $this->actingAs($this->admin)
            ->post('/projects', $this->isian(['judul' => '']))
            ->assertSessionHasErrors('judul');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_tambah_project_gagal_saat_thumbnail_pdf(): void
    {
        $pdf = UploadedFile::fake()->createWithContent('dokumen.pdf', '%PDF-1.4 isi');

        $this->actingAs($this->admin)
            ->post('/projects', $this->isian(['thumbnail' => $pdf]))
            ->assertSessionHasErrors('thumbnail');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_admin_menambah_project_dengan_gambar(): void
    {
        $this->actingAs($this->admin)
            ->post('/projects', $this->isian(['thumbnail' => $this->gambar()]))
            ->assertSessionHasNoErrors()
            ->assertRedirect('/projects');

        $project = Project::firstOrFail();
        $this->assertSame('project-baru', $project->slug);
        Storage::disk('public')->assertExists($project->thumbnail);
    }

    public function test_mengganti_thumbnail_menghapus_file_lama(): void
    {
        Storage::disk('public')->put('projects/thumbnails/lama.png', 'lama');
        $project = Project::factory()->create(['thumbnail' => 'projects/thumbnails/lama.png']);

        $this->actingAs($this->admin)
            ->put('/projects/'.$project->id, $this->isian(['thumbnail' => $this->gambar()]))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing('projects/thumbnails/lama.png');
        Storage::disk('public')->assertExists($project->fresh()->thumbnail);
    }

    public function test_menghapus_project_ikut_menghapus_thumbnail_dan_galeri(): void
    {
        $files = ['projects/thumbnails/a.png', 'projects/gallery/b.png', 'projects/gallery/c.png'];
        foreach ($files as $file) {
            Storage::disk('public')->put($file, 'isi');
        }

        $project = Project::factory()->create(['thumbnail' => $files[0]]);
        $project->images()->create(['path' => $files[1]]);
        $project->images()->create(['path' => $files[2]]);

        $this->actingAs($this->admin)->delete('/projects/'.$project->id)->assertRedirect('/projects');

        $this->assertModelMissing($project);
        $this->assertDatabaseCount('project_images', 0);
        Storage::disk('public')->assertMissing($files);
    }

    private function isian(array $ubah = []): array
    {
        return array_merge([
            'judul'       => 'Project Baru',
            'category_id' => Category::factory()->create()->id,
            'stack'       => 'Laravel',
            'deskripsi'   => 'Deskripsi project baru.',
            'status'      => 'published',
        ], $ubah);
    }

    // PNG polos 800x600 disusun manual supaya test tidak butuh ekstensi GD.
    private function gambar(): UploadedFile
    {
        $bagian = fn (string $tipe, string $isi) => pack('N', strlen($isi)).$tipe.$isi.pack('N', crc32($tipe.$isi));

        $png = "\x89PNG\r\n\x1a\n"
            .$bagian('IHDR', pack('NNCCCCC', 800, 600, 8, 0, 0, 0, 0))
            .$bagian('IDAT', gzcompress(str_repeat("\0".str_repeat("\x99", 800), 600)))
            .$bagian('IEND', '');

        return UploadedFile::fake()->createWithContent('gambar.png', $png);
    }
}
