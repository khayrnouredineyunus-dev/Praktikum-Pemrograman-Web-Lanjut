<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $judul = 'Project '.fake()->unique()->numberBetween(1, 99999);

        return [
            'judul'             => $judul,
            'slug'              => fn (array $atribut) => Str::slug($atribut['judul']),
            'category_id'       => Category::factory(),
            'stack'             => 'Laravel, MySQL',
            'short_description' => 'Ringkasan project.',
            'deskripsi'         => 'Deskripsi project untuk test.',
            'status'            => 'published',
            'project_date'      => '2026-05-01',
            'is_featured'       => false,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft']);
    }
}
