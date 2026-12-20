<?php

namespace App\Observers;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryObserver
{
    public function saved(Category $category): void
    {
        $this->bersihkanCache();
    }

    public function deleted(Category $category): void
    {
        $this->bersihkanCache();
    }

    private function bersihkanCache(): void
    {
        Cache::forget('portfolio.categories');
        // Kartu project unggulan memuat nama kategori.
        Cache::forget('portfolio.featured');
        // Jumlah project per kategori ikut berubah.
        Cache::forget('portfolio.category-counts');
    }
}
