<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $nama = 'Kategori '.fake()->unique()->numberBetween(1, 99999);

        return [
            'name' => $nama,
            'slug' => Str::slug($nama),
        ];
    }
}
