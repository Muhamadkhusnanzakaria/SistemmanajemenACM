<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: {
            navy: { 950:'#0b1526', 900:'#132038', 800:'#1f3864' },
            gold: { DEFAULT:'#c9a227', soft:'#e6c766' },
        }}}}
    </script>
</head>
<body class="min-h-screen flex items-center justify-center bg-navy-950 text-white p-6">
    <div class="text-center max-w-md">
        <div class="text-gold font-mono text-6xl font-extrabold mb-4">404</div>
        <h1 class="text-xl font-extrabold mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-slate-400 text-sm mb-8">
            Halaman yang kamu cari tidak ada, sudah dipindah, atau URL-nya salah ketik.
        </p>
        <a href="{{ route('dashboard') }}" class="inline-block bg-gold hover:bg-gold-soft text-navy-950 font-bold px-5 py-2.5 rounded-lg text-sm">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
