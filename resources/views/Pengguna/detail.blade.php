@extends('layouts.pengguna.app')

@section('title', $berita->title)

@section('content')
<main class="container" style="margin-top: 50px; margin-bottom: 100px;">
    <article style="background: white; padding: 40px; border-radius: 15px; border: 1px solid #ddd; max-width: 800px; margin: 0 auto; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <img src="{{ asset('storage/images/' . $berita->image) }}" 
             alt="{{ $berita->title }}" 
             style="width: 100%; height: auto; border-radius: 10px; margin-bottom: 30px; object-fit: cover;">
        
        <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: #1a1a1a; line-height: 1.2;">
            {{ $berita->title }}
        </h1>
        
        <p style="color: #888; font-size: 0.9rem; margin-bottom: 30px; display: flex; align-items: center; gap: 10px;">
            <i class="far fa-calendar-alt"></i> Diterbitkan pada: {{ $berita->created_at->format('d M Y') }} 
            <span style="color: #eee;">|</span> 
            <span style="background: #f4f4f4; padding: 2px 10px; border-radius: 20px; color: #555;">{{ $berita->kategori->name ?? 'News' }}</span>
        </p>
        
        <div style="font-size: 1.15rem; line-height: 1.8; color: #333; text-align: justify; white-space: pre-line;">
            {!! $berita->content !!}
        </div>

        <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">
        
        <div style="text-align: center;">
            <a href="{{ url('/') }}" style="display: inline-block; padding: 10px 25px; background: #000; color: #fff; font-weight: bold; text-decoration: none; border-radius: 5px; transition: 0.3s;">
                ← Kembali ke Beranda
            </a>
        </div>
        
    </article>
</main>

<style>
    /* Tambahan agar responsive di HP */
    @media (max-width: 768px) {
        article { padding: 20px; margin: 10px; }
        h1 { font-size: 1.8rem; }
    }
</style>
@endsection