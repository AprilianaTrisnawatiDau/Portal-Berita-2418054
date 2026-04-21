<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; // PERBAIKAN: Wajib diimport
use Illuminate\Support\Facades\Validator; // PERBAIKAN: Wajib diimport agar tidak merah
use Illuminate\Support\Str; // PERBAIKAN: Wajib diimport untuk Str::slug

class CategoryService extends Controller
{
    public function get()
    {
        $categories = Category::latest()->get();
        
        // PERBAIKAN: Collection get() selalu true, gunakan isNotEmpty()
        if ($categories->isNotEmpty()) {
            return response()->json([
                'status' => true,
                'message' => 'Berhasil',
                'data' => $categories
            ]);
        }
        
        return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    public function detail(int $id)
    {
        // find() mengembalikan null jika tidak ada, jadi pengecekan ini sudah benar
        $category = Category::find($id);

        if ($category) {
            return response()->json([
                'status' => true,
                'message' => 'Berhasil',
                'data' => $category
            ]);
        }

        return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:categories,name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Berhasil menambahkan data',
            'data' => $category
        ], 201); // 201 = Created
    }

    // CATATAN: Method store() duplikat sebelumnya sudah saya hapus

    public function update(Request $request, int $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['error' => 'Kategori tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            // PERBAIKAN: Tambahkan ignore ID agar bisa update nama yang sama tanpa error 'already taken'
            'name' => 'required|string|max:100|unique:categories,name,' . $id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        if ($request->name !== $category->name) {
            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name)
            ]);
            
            return response()->json([
                'status' => true,
                'message' => 'Kategori berhasil diupdate',
                'data' => $category->getChanges()
            ], 200);
        }

        return response()->json(['status' => true, 'message' => 'Tidak ada data yang diupdate']);
    }

    public function destroy(int $id)
    {
        $category = Category::find($id);
        
        if (!$category) {
            return response()->json(['error' => 'Kategori tidak ditemukan'], 404);
        }
        
        $category->delete();
        
        return response()->json([
            'status' => true,
            'message' => 'Kategori berhasil dihapus',
            'data' => $category
        ], 200);
    }
}