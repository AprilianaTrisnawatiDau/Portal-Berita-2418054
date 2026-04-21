<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaPenggunaController extends Controller
{
    public function index()
    {
        $berita = Berita::with('kategori')->latest()->paginate(6);
        return view('pengguna.welcome', compact('berita'));
    }

    public function show($id)
    {
        $berita = Berita::with('kategori')->find($id);
        return view('pengguna.detail', compact('berita'));
    }

    public function about()
    {
        return view('pengguna.about');
    }
}
