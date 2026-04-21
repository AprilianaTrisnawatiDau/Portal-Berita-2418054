<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="/" class="logo">HYBEfan</a>
            <div class="menu">
                <a href="/">Home</a>
                <a href="/about">About</a>
                <a href="/daftar-kategori">Kategori</a>
            </div>
        </div>
    </nav>
    @yield('content')
    <footer><p>Copyright © HYBEfan Blog 2026</p></footer>
</body>
</html>