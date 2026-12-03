<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SABP PT. Algoritma Cipta Media</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: {
                navy: { 950:'#0b1526', 900:'#132038', 800:'#1f3864', 700:'#2a4a80' },
                gold: { DEFAULT:'#c9a227', soft:'#e6c766' },
            }}}
        }
    </script>
    <style>
        details > summary { list-style: none; cursor: pointer; }
        details > summary::-webkit-details-marker { display: none; }
        details > summary .chev { transition: transform .15s; }
        details[open] > summary .chev { transform: rotate(90deg); }
    </style>
</head>
<body class="bg-[#f6f4ee] text-slate-800">
@php
    $unreadCount = auth()->check() ? \App\Models\Notification::where('user_id', auth()->id())->whereNull('read_at')->count() : 0;
    $pendingApprovalCount = auth()->check() ? \App\Models\ApprovalStep::where('approver_id', auth()->id())->where('status', 'pending')->count() : 0;

    // Deteksi grup mana yang sedang aktif, supaya <details> grup itu otomatis
    // terbuka saat pertama kali halaman dimuat (grup lain tetap tertutup).
    $groupActive = [
        'administrasi' => request()->routeIs(['letters.*', 'documents.*', 'document-categories.*']),
        'pengajuan'    => request()->routeIs(['requests.*', 'approvals.*']),
        'client'       => request()->routeIs(['clients.*', 'projects.*', 'tasks.mine']),
        'keuangan'     => request()->routeIs(['invoices.*', 'expense-transactions.*', 'expense-categories.*']),
        'procurement'  => request()->routeIs(['procurement-requests.*', 'vendors.*']),
        'aset'         => request()->routeIs(['assets.*', 'asset-categories.*']),
        'sdm'          => request()->routeIs(['employees.*', 'employee-documents.*', 'departments.*', 'positions.*']),
        'pengaturan'   => request()->routeIs(['notifications.*', 'users.*', 'roles.*', 'audit-logs.*']),
    ];
@endphp
<div class="min-h-screen grid grid-cols-[250px_1fr]">
    <aside class="bg-navy-950 text-slate-300 p-5 flex flex-col overflow-y-auto">
        <div class="flex items-center gap-2 text-white font-extrabold pb-4 border-b border-white/10 mb-4">
            <span class="w-2 h-2 rounded-full bg-gold"></span> SABP · ACM
        </div>
        <nav class="space-y-1 text-sm">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('dashboard') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Dashboard</a>
            @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermission('report.view'))
            <a href="{{ route('reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('reports.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Laporan</a>
            @endif

            <details class="pt-2" @if($groupActive['administrasi']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Administrasi
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('letters.index', ['type' => 'outgoing']) }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('letters.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Surat</a>
                    <a href="{{ route('documents.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('documents.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Dokumen</a>
                    <a href="{{ route('document-categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('document-categories.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Kategori Dokumen</a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['pengajuan']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Pengajuan
                    @if ($pendingApprovalCount > 0)
                        <span class="bg-red-500 text-white text-[10px] font-bold rounded-full px-1.5 py-0.5 ml-auto">{{ $pendingApprovalCount }}</span>
                    @endif
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('requests.create') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('requests.create') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Buat Pengajuan Cuti</a>
                    <a href="{{ route('requests.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('requests.index') || request()->routeIs('requests.show') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Pengajuan Saya</a>
                    <a href="{{ route('approvals.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('approvals.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">
                        <span>Approval</span>
                        @if ($pendingApprovalCount > 0)
                            <span class="bg-red-500 text-white text-[10px] font-bold rounded-full px-1.5 py-0.5">{{ $pendingApprovalCount }}</span>
                        @endif
                    </a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['client']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Client & Project
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('clients.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('clients.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Data Client</a>
                    <a href="{{ route('projects.index', ['scope' => 'all']) }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('projects.*') && request('scope') !== 'mine' ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Semua Project</a>
                    <a href="{{ route('projects.index', ['scope' => 'mine']) }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('projects.*') && request('scope') === 'mine' ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Project Saya</a>
                    <a href="{{ route('tasks.mine') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('tasks.mine') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Task Saya</a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['keuangan']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Keuangan
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('invoices.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('invoices.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Invoice</a>
                    <a href="{{ route('expense-transactions.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('expense-transactions.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Pengeluaran</a>
                    <a href="{{ route('expense-categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('expense-categories.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Kategori Pengeluaran</a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['procurement']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Procurement
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('procurement-requests.create') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('procurement-requests.create') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Buat Pengajuan Barang</a>
                    <a href="{{ route('procurement-requests.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('procurement-requests.index') || request()->routeIs('procurement-requests.show') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Pengajuan Barang Saya</a>
                    <a href="{{ route('vendors.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('vendors.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Vendor</a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['aset']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Aset
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('assets.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('assets.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Data Aset</a>
                    <a href="{{ route('asset-categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('asset-categories.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Kategori Aset</a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['sdm']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> SDM
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('employees.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('employees.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Karyawan</a>
                    <a href="{{ route('employee-documents.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('employee-documents.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Dokumen Karyawan</a>
                    <a href="{{ route('departments.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('departments.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Departemen</a>
                    <a href="{{ route('positions.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('positions.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Jabatan</a>
                </div>
            </details>

            <details class="pt-1" @if($groupActive['pengaturan']) open @endif>
                <summary class="flex items-center gap-1.5 px-3 py-2 text-[11px] uppercase tracking-wide text-slate-500 hover:text-slate-300">
                    <span class="chev">&#9656;</span> Pengaturan
                </summary>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('notifications.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">
                        <span>Notifikasi</span>
                        @if ($unreadCount > 0)
                            <span class="bg-red-500 text-white text-[10px] font-bold rounded-full px-1.5 py-0.5">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('users.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Pengguna</a>
                    <a href="{{ route('roles.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('roles.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Role & Permission</a>
                    @if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasPermission('audit.view'))
                    <a href="{{ route('audit-logs.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5 {{ request()->routeIs('audit-logs.*') ? 'bg-gold/10 text-gold-soft border border-gold/30' : '' }}">Audit Log</a>
                    @endif
                </div>
            </details>
        </nav>

        <div class="mt-auto pt-4 border-t border-white/10">
            <div class="flex items-center gap-2 bg-white/5 rounded-lg p-2 mb-2">
                <div class="w-8 h-8 rounded-full bg-gold text-navy-950 font-bold flex items-center justify-center text-sm">
                    {{ strtoupper(substr(auth()->user()->username ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-white text-sm font-semibold truncate">{{ auth()->user()->username ?? '-' }}</div>
                    <div class="text-[11px] text-slate-400">{{ auth()->user()?->roles->pluck('name')->join(', ') ?: '-' }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full text-sm border border-white/15 rounded-lg py-1.5 hover:border-white/30">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="p-8">
        @if (session('success'))
            <div class="mb-5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-3 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-lg bg-red-50 text-red-700 border border-red-200 px-4 py-3 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 text-red-700 border border-red-200 px-4 py-3 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
