<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_hanya_menampilkan_project_published_sembilan_per_halaman(): void
    {
        Project::factory()->count(11)->create();
        Project::factory()->draft()->create(['judul' => 'Project Rahasia']);

        $this->get('/projects')
            ->assertOk()
            ->assertDontSee('Project Rahasia')
            ->assertViewHas('projects', fn ($projects) => $projects->count() === 9 && $projects->total() === 11);

        $this->get('/projects?page=2')
            ->assertOk()
            ->assertDontSee('Project Rahasia')
            ->assertViewHas('projects', fn ($projects) => $projects->count() === 2);
    }

    public function test_pencarian_berdasarkan_judul(): void
    {
        Project::factory()->create(['judul' => 'Aplikasi Kasir']);
        Project::factory()->create(['judul' => 'Portal Berita']);

        $this->get('/projects?search=kasir')
            ->assertOk()
            ->assertSee('Aplikasi Kasir')
            ->assertDontSee('Portal Berita');
    }

    public function test_filter_dan_urutan_jalan_bersamaan_dan_terbawa_ke_halaman_dua(): void
    {
        $web     = Category::factory()->create(['name' => 'Web', 'slug' => 'web']);
        $laravel = Technology::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

        // Dibuat dari huruf belakang supaya urutan A-Z benar-benar teruji.
        foreach (array_reverse(range('A', 'J')) as $huruf) {
            Project::factory()->for($web)->create(['judul' => "Cocok $huruf"])
                ->technologies()->attach($laravel);
        }
        Project::factory()->for($web)->create(['judul' => 'Beda Teknologi']);
        Project::factory()->create(['judul' => 'Beda Kategori'])->technologies()->attach($laravel);

        $respons = $this->get('/projects?category=web&technology=laravel&sort=az')
            ->assertOk()
            ->assertSeeInOrder(['Cocok A', 'Cocok B', 'Cocok I'])
            ->assertDontSee('Beda Teknologi')
            ->assertDontSee('Beda Kategori');

        $projects = $respons->viewData('projects');
        $this->assertSame(10, $projects->total());

        parse_str(parse_url($projects->nextPageUrl(), PHP_URL_QUERY), $query);
        $this->assertEquals(
            ['category' => 'web', 'technology' => 'laravel', 'sort' => 'az', 'page' => '2'],
            $query
        );

        $this->get($projects->nextPageUrl())->assertOk()->assertSee('Cocok J')->assertDontSee('Cocok A');
    }

    public function test_detail_project_published_bisa_dibuka(): void
    {
        $project = Project::factory()->create(['judul' => 'Aplikasi Kasir', 'project_date' => '2026-05-02']);

        $this->get('/projects/'.$project->slug)
            ->assertOk()
            ->assertSee('Aplikasi Kasir')
            ->assertSee('2 Mei 2026');
    }

    public function test_detail_project_draft_404_untuk_pengunjung(): void
    {
        $project = Project::factory()->draft()->create();

        $this->get('/projects/'.$project->slug)->assertNotFound();
    }
}
