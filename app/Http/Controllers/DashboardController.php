<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Key cache portfolio yang dipantau dan bisa dibersihkan dari dashboard.
    private const KEY_CACHE = [
        'portfolio.featured'        => 'Project unggulan di Home',
        'portfolio.technologies'    => 'Daftar teknologi',
        'portfolio.categories'      => 'Daftar kategori untuk filter',
        'portfolio.category-counts' => 'Jumlah project per kategori',
    ];

    public function index()
    {
        $stats = [
            'posts'     => Post::count(),
            'published' => Post::published()->count(),
            'draft'     => Post::where('status', 'draft')->count(),
            'projects'  => Project::count(),
            'images'    => ProjectImage::count(),
            'users'     => User::count(),
            'messages'  => Contact::count(),
            'unread'    => Contact::where('is_read', false)->count(),
            'categories'   => Category::count(),
            'technologies' => Technology::count(),
        ];

        $latestPosts = Post::latest()->take(5)->get();

        $latestProjects = Project::with('category')->latest()->take(5)->get();

        $topProjects = Project::withCount('images')
            ->orderByDesc('images_count')
            ->orderBy('judul')
            ->take(5)
            ->get();

        // Status cache dan antrean hanya dihitung untuk admin.
        $statusCache = [];
        $antrean     = null;

        if (auth()->user()->role === 'admin') {
            foreach (self::KEY_CACHE as $key => $keterangan) {
                $statusCache[] = [
                    'key'        => $key,
                    'keterangan' => $keterangan,
                    'ada'        => Cache::has($key),
                ];
            }

            $antrean = [
                'pending' => DB::table('jobs')->count(),
                'gagal'   => DB::table('failed_jobs')->count(),
            ];
        }

        return view('dashboard', compact('stats', 'latestPosts', 'latestProjects', 'topProjects', 'statusCache', 'antrean'));
    }

    public function bersihkanCache()
    {
        // Hanya key portfolio yang dihapus. cache:clear akan ikut mereset hitungan throttle.
        foreach (array_keys(self::KEY_CACHE) as $key) {
            Cache::forget($key);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}
