<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.admin.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        Category::create($request->all());
        return redirect()->route('categories.index')->with('success', "Berhasil Menambahkan Kategori");
    }

   public function edit($id)
{
    $category = \App\Models\Category::findOrFail($id);
    return view('categories.admin.edit', compact('category'));
}

public function update(Request $request, $id)
{
    $request->validate(['name' => 'required']);
    $category = \App\Models\Category::findOrFail($id);
    $category->update($request->all());
    
    return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate');
}

    public function destroy($id)
    {
        Category::destroy($id);
        return redirect()->route('categories.index');
    }
}