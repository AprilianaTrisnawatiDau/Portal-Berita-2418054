@extends('layouts.pengguna.app')

@section('title', 'About Us')

@section('content')
    <header style="background: #1a1a1a; color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 3rem; margin-bottom: 10px;">About HYBEfan</h1>
            <p style="font-style: italic; opacity: 0.8;">"Music and Artists that Move the World."</p>
        </div>
    </header>

    <main class="container" style="padding: 50px 20px; max-width: 900px; margin: 0 auto;">
        <section style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #eee;">
            <h2 style="color: #000; border-bottom: 3px solid #000; display: inline-block; margin-bottom: 20px; padding-bottom: 5px;">Our Story</h2>
            <p style="line-height: 1.8; color: #444; font-size: 1.1rem; margin-bottom: 40px; text-align: justify;">
                HYBEfan lahir dari kecintaan mendalam terhadap ekosistem musik yang dibangun oleh HYBE Labels. 
                Kami bukan sekadar portal berita, melainkan rumah bagi para penggemar untuk mendapatkan update 
                terpercaya mengenai idola mereka. Kami percaya bahwa musik adalah bahasa universal yang menyatukan kita semua.
            </p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; border-left: 5px solid #000;">
                    <h3 style="margin-top: 0; color: #000;">Visi</h3>
                    <p style="color: #666; line-height: 1.6;">Menjadi pusat informasi komunitas penggemar HYBE terbesar dan paling positif di Indonesia.</p>
                </div>
                
                <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; border-left: 5px solid #27ae60;">
                    <h3 style="margin-top: 0; color: #27ae60;">Misi</h3>
                    <p style="color: #666; line-height: 1.6;">Menyajikan berita akurat, mendukung kampanye positif idola, dan membangun koneksi antar fans.</p>
                </div>
            </div>
        </section>
    </main>

    <style>
        /* Responsive Fix untuk Visi & Misi di HP */
        @media (max-width: 600px) {
            section div {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection