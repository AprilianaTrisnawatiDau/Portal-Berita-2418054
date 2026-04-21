@extends('layouts.pengguna.app') 

@section('content')
<div style="padding: 50px;">
    <h2>Daftar Kategori</h2>
    <ul>
        @foreach($categories as $item)
            <li>{{ $item->name }}</li>
        @endforeach
    </ul>
</div>
@endsection

@section('title', 'Daftar Kategori')

@section('content')
<div class="container" style="padding: 50px 20px;">
    <h2 style="margin-bottom: 30px; border-bottom: 2px solid #000; display: inline-block;">Semua Kategori</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
        @forelse($categories as $item)
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; border: 1px solid #eee;">
                <h3 style="margin: 0; color: #333;">{{ $item->name }}</h3>
                <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                <a href="#" style="color: #000; text-decoration: none; font-weight: bold; font-size: 14px;">Eksplor Berita &rarr;</a>
            </div>
        @empty
            <p>Belum ada kategori yang ditambahkan oleh admin.</p>
        @endforelse
    </div>
</div>
@endsection