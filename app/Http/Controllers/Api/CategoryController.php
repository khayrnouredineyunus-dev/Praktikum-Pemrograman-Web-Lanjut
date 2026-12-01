<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     * projects_count hanya menghitung project berstatus published.
     */
    public function index()
    {
        $categories = Category::withCount([
            'projects' => fn ($q) => $q->where('status', 'published'),
        ])->orderBy('name')->get();

        return CategoryResource::collection($categories);
    }
}
