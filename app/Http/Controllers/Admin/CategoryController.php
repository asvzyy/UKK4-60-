<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index () {
        $categories = Category::all();
        return view ('admin.categories.index', compact('categories'));
    }

    public function store (Request $request) {
        $request->validate(['name'=> 'required|string|max:255']);
        Category::create($request->only('name'));
        return back()->with('success', 'Kategori Berhasil Ditambahkan!');
    }

    public function destroy (Category $category) {
        $category->delete();
        return back ()-> with('success', "Kategori {$category->name} Berhasil Dihapus!");
    }
}
