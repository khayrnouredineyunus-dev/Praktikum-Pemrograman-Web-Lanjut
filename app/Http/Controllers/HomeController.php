<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Project::with('category', 'technologies')
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        $technologies = Technology::orderBy('name')->get();

        $categoryCounts = Category::withCount([
            'projects' => fn ($q) => $q->where('status', 'published'),
        ])->orderBy('name')->get();

        return view('home', [
            'nama'           => 'Khayr Nouredine Yunus',
            'peran'          => 'Mahasiswa D-IV Teknologi Rekayasa Perangkat Lunak',
            'ringkas'        => 'Mahasiswa Teknologi Rekayasa Perangkat Lunak di Sekolah Vokasi Universitas Gadjah Mada dengan minat pada pengembangan perangkat lunak secara menyeluruh, mulai dari aplikasi web, aplikasi mobile, hingga perancangan basis data. Terbiasa mengerjakan proyek individu maupun tim, termasuk kompetisi pengembangan perangkat lunak, dengan fokus pada praktik rekayasa perangkat lunak yang baik dari tahap desain hingga pengujian.',
            'featured'       => $featured,
            'technologies'   => $technologies,
            'categoryCounts' => $categoryCounts,
        ]);
    }
}
