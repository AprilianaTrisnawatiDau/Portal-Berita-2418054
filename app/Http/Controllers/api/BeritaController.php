<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    //get all news (READ)

    public function index()
    {
        $news = Berita::all();

        //api response
        return response()->json([
            'message' => 'News retrieved successfully',
            'data' => $news,
        ], 200);

        //web / tanpa api response
        return view('berita.index', compact('berita'));
    }

    //create news (CREATE)

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isi' => 'required|string',
            'category_id' => 'required',
        ]);

        $news = Berita::create($validated);

        return response()->json([
            'message' => 'News created successfully',
            'data' => $news,
        ], 201);
    }


    //get news by id (READ)
    public function show($id)
    {
        $news = Berita::findOrFail($id);
       return response()->json([
        'message' => 'News retrieved successfully',
        'data' => $news,
       ], 201);
    }

    //update news (UPDATE)

    public function update(Request $request, $id)
    {
        $news = Berita::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isi' => 'required|string',
            'category_id' => 'required',
        ]);

        $news->update($validated);

        return response()->json([
            'message' => 'News updated successfully',
            'data' => $news,
        ], 200);
    }


    // delete news (DELETE)
    
    public function destroy($id)
    {
        $news = Berita::findOrFail($id);
        $news->delete();

        return response()->json([
            'message' => 'News deleted successfully',
        ], 200);
    }
}
