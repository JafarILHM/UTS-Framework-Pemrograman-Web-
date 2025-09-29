<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas UTS Pemrograman Web</title>
    <style>
        body { font-family: sans-serif; margin: 0; }
        header, footer { background-color: #f2f2f2; padding: 20px; text-align: center; }
        main { padding: 40px; }
    </style>
</head>
<body>

    <header>
        <h1>Header Halaman</h1>
    </header>

    <main>
        {{-- Konten dari halaman spesifik akan dimasukkan di sini --}}
        @yield('content')
    </main>

    <footer>
        <p>Footer Halaman &copy; 2025</p>
    </footer>

</body>
</html>
