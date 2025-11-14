<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Galeri Sekolah</title>
        <meta http-equiv="refresh" content="0; url={{ route('home') }}">
    </head>
    <body>
        <div style="text-align: center; padding: 50px; font-family: Arial, sans-serif;">
            <h1>Galeri Sekolah</h1>
            <p>Mengarahkan ke halaman utama...</p>
            <p><a href="{{ route('home') }}">Klik di sini jika tidak otomatis redirect</a></p>
        </div>
    </body>
</html>

