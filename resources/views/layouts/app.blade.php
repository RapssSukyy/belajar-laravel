<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>halaman profil</h1>
    
    <header>
        <ui>
            <li><a href="/">Home</a></li>
            <li><a href="/profil">Profil</a></li>
            <li><a href="/kontak">Kontak</a></li>
            <li><a href="/tentang">Tentang</a></li>
        </ui>
    </header>

    <!-- konten utama -->
    @yield('konten utama')

    <footer>
        <p>&copy; 2026</p>
    </footer>
</body>
</html>