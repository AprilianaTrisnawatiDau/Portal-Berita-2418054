@extends('layouts.pengguna.app')

@section('title', 'Home')

@section('content')
    <header>
        <div class="container">
            <h1>Welcome to HYBEfan!</h1>
            <p>"Your ultimate destination for everything HYBE. We believe in music, and we believe in our idols."</p>
        </div>
    </header>

    <div class="container" style="padding-top: 30px;">
        <div class="news-grid">
            @foreach($berita as $b)
            <div class="card">
                <img src="{{ asset('storage/images/' . $b->image) }}" alt="{{ $b->title }}">
                <div class="card-content">
                    <h2>{{ $b->title }}</h2>
                    <p>{!! \Illuminate\Support\Str::limit($b->content, 100) !!}</p>
                    <a href="{{ url('/berita/'.$b->id) }}" class="btn-read">Read more →</a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="pagination">
            @if($berita->onFirstPage())
                <span class="disabled">Newer</span>
            @else
                <a href="{{ $berita->previousPageUrl() }}">Newer</a>
            @endif

            {{-- Custom simple pagination numbers --}}
            @for ($i = 1; $i <= $berita->lastPage(); $i++)
                <a href="{{ $berita->url($i) }}" class="{{ $berita->currentPage() == $i ? 'active' : '' }}">{{ $i }}</a>
            @endfor
            
            @if($berita->hasMorePages())
                <a href="{{ $berita->nextPageUrl() }}">Older</a>
            @else
                <span class="disabled">Older</span>
            @endif
        </div>
    </div>
@endsection