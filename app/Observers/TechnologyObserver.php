<?php

namespace App\Observers;

use App\Models\Technology;
use Illuminate\Support\Facades\Cache;

class TechnologyObserver
{
    public function saved(Technology $technology): void
    {
        $this->bersihkanCache();
    }

    public function deleted(Technology $technology): void
    {
        $this->bersihkanCache();
    }

    private function bersihkanCache(): void
    {
        Cache::forget('portfolio.technologies');
        // Kartu project unggulan memuat nama teknologi.
        Cache::forget('portfolio.featured');
    }
}
