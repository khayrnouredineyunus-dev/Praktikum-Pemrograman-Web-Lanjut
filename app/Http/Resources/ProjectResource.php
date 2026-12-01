<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Bentuk JSON satu project. Kolom proyek ini memakai nama
     * judul dan short_description, jadi dipetakan ke title dan summary.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title'        => $this->judul,
            'slug'         => $this->slug,
            'summary'      => $this->short_description,
            'thumbnail'    => $this->thumbnail ? asset('storage/'.$this->thumbnail) : null,
            'category'     => $this->category?->name,
            'technologies' => $this->technologies->pluck('name'),
        ];
    }
}
