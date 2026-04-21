<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::with('kategori')->paginate(10);
        return view('berita.index', compact('berita'));

        return response()->json([
            'success' => true,
            'data' => $berita
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('berita.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:berita,slug',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('images', $request->file('image'), $imageName);
        }

        Berita::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'image' => $imageName,
            'user_id' => auth()->id() ?? 1, 
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit($id)
    {
        $berita = Berita::find($id);
        $categories = Category::all();
        return view('berita.edit', compact('berita', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:berita,slug,' . $id,
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $berita = Berita::findOrFail($id);
        
        if ($request->hasFile('image')) {
            // Delete old image
            if ($berita->image) {
                Storage::disk('public')->delete('images/' . $berita->image);
            }
            $imageName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('images', $request->file('image'), $imageName);
            $berita->image = $imageName;
        }

        $berita->title = $request->title;
        $berita->slug = $request->slug;
        $berita->content = $request->content;
        $berita->category_id = $request->category_id;
        $berita->save();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diupdate');
    }

    public function destroy($id)
    {
        $berita = Berita::find($id);
        $berita->delete();
        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus');
    }
}
