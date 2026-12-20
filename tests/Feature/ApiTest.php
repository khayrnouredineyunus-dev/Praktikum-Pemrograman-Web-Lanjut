<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private const KOLOM = ['title', 'slug', 'summary', 'thumbnail', 'category', 'technologies'];

    public function test_api_daftar_project_tanpa_draft(): void
    {
        Project::factory()->create(['judul' => 'Project Tampil']);
        Project::factory()->draft()->create(['judul' => 'Project Rahasia']);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => self::KOLOM], 'links', 'meta' => ['total', 'per_page']])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Project Tampil')
            ->assertJsonMissing(['title' => 'Project Rahasia']);
    }

    public function test_api_detail_project(): void
    {
        $project = Project::factory()->create();
        $draft   = Project::factory()->draft()->create();

        $this->getJson('/api/projects/'.$project->slug)
            ->assertOk()
            ->assertJsonStructure(['data' => self::KOLOM])
            ->assertJsonPath('data.slug', $project->slug);

        $this->getJson('/api/projects/'.$draft->slug)->assertNotFound();
    }

    public function test_api_kategori_menghitung_project_published(): void
    {
        $web = Category::factory()->create(['name' => 'Web']);
        Project::factory()->count(2)->for($web)->create();
        Project::factory()->draft()->for($web)->create();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Web')
            ->assertJsonPath('data.0.projects_count', 2);
    }

    public function test_api_teknologi(): void
    {
        Technology::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

        $this->getJson('/api/technologies')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'laravel');
    }
}
