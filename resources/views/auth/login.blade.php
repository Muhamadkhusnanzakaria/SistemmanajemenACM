<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SABP PT. Algoritma Cipta Media</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#0b1526] p-6">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl p-8">
        <div class="flex items-center gap-2 font-extrabold text-[#132038] mb-1">
            <span class="w-2 h-2 rounded-full bg-[#c9a227]"></span> SABP · ACM
        </div>
        <h1 class="text-lg font-bold text-[#132038] mb-1">Sistem Administrasi & Birokrasi</h1>
        <p class="text-sm text-slate-500 mb-6">PT. Algoritma Cipta Media</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 text-red-700 border border-red-200 px-3 py-2 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Username / Email</label>
                <input type="text" name="username" value="{{ old('username') }}" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#2a4a80]">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#2a4a80]">
            </div>
            <button type="submit"
                    class="w-full bg-[#1f3864] hover:bg-[#2a4a80] text-white font-bold rounded-lg py-2.5 text-sm">
                Masuk
            </button>
        </form>

        <div class="mt-5 text-xs text-slate-500 bg-slate-50 border border-dashed border-slate-300 rounded-lg p-3">
            Akun awal (dari seeder): <b>admin</b> / <b>admin123</b> — segera ganti setelah login pertama.
        </div>
    </div>
</body>
</html>
