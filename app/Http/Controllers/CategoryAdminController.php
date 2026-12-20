<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryAdminController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('projects')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function update(Request $request, Category $category)
    {
        // Tiap baris punya form sendiri, jadi error dipisah per kategori.
        $data = $request->validateWithBag('kategori'.$category->id, [
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Nama kategori sudah dipakai.',
        ]);

        // Slug tidak ikut diubah supaya link filter lama tetap jalan.
        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Nama kategori berhasil diubah.');
    }
}
