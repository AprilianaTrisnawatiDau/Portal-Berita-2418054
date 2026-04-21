<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class BeritaService extends Controller
{
    public function get()
    {
       
        $berita = Berita::with('kategori')->latest()->get();

        if ($berita->isNotEmpty()) {
            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengambil data berita',
                'data' => $berita
            ], 200);
        }

        return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    public function detail(int $id)
    {
        $berita = Berita::with('kategori')->find($id);

        if ($berita) {
            return response()->json([
                'status' => true,
                'message' => 'Berhasil mengambil detail berita',
                'data' => $berita
            ], 200);
        }

        return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
    }
public function store(Request $request)
{
    // 1. Validation
    $validator = Validator::make($request->all(), [
        'category_id' => 'required|exists:categories,id',
        'title'       => 'required|string|max:255|unique:berita,title',
        'content'     => 'required|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Added image validation
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    // 2. Handle Image Upload (Optional)
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
    }

    // 3. Create Data
   $berita = Berita::create([
    'category_id' => $request->category_id,
    'user_id'     => 1, 
    'title'       => $request->title,
    'slug'        => Str::slug($request->title),
    'content'     => $request->content,
    'image'       => $imagePath, // Jika pakai upload image
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Berhasil menambahkan berita',
        'data' => $berita
    ], 201);
}

    public function update(Request $request, int $id)
    {
        $berita = Berita::find($id);

        if (!$berita) {
            return response()->json(['status' => false, 'message' => 'Berita tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'exists:categories,id',
            'title'       => 'string|max:255|unique:berita,title,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
         }
        $berita->update([
            'category_id' => $request->category_id,
            'user_id'     => 1, 
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'content'     => $request->content,
            'image'       => $imagePath,
          
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Berita berhasil diupdate',
            'data' => $berita->getChanges()
        ], 200);
    }

    public function destroy(int $id)
{
    $berita = Berita::find($id);

    if (!$berita) {
        return response()->json(['status' => false, 'message' => 'Berita tidak ditemukan'], 404);
    }

  
    if ($berita->image) {
       
        if (Storage::disk('public')->exists($berita->image)) {
            Storage::disk('public')->delete($berita->image);
        }
    }

   
    $berita->delete();

    return response()->json([
        'status' => true,
        'message' => 'Berita berhasil dihapus dan file gambar dibersihkan'
    ], 200);
}
}