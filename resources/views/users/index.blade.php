@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Pengguna</h1>
        <p class="text-sm text-slate-500">Akun login yang bisa mengakses sistem, terhubung ke data karyawan.</p>
    </div>
    <a href="{{ route('users.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Pengguna</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Username</th>
                <th class="text-left px-4 py-3">Email</th>
                <th class="text-left px-4 py-3">Karyawan</th>
                <th class="text-left px-4 py-3">Role</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($users as $user)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900 font-mono">{{ $user->username }}</td>
                <td class="px-4 py-3">{{ $user->email }}</td>
                <td class="px-4 py-3">{{ $user->employee?->full_name ?? '-' }}</td>
                <td class="px-4 py-3">
                    @forelse ($user->roles as $role)
                        <span class="inline-block text-[11px] font-bold bg-navy-800/5 text-navy-800 px-2 py-0.5 rounded-full mr-1 mb-1">{{ $role->name }}</span>
                    @empty
                        <span class="text-slate-400 text-xs">— belum ada role —</span>
                    @endforelse
                </td>
                <td class="px-4 py-3">
                    @php
                        $statusMap = [
                            'active' => ['Aktif', 'bg-emerald-50 text-emerald-700'],
                            'inactive' => ['Nonaktif', 'bg-slate-100 text-slate-500'],
                            'suspended' => ['Ditangguhkan', 'bg-red-50 text-red-600'],
                        ];
                        [$label, $cls] = $statusMap[$user->status] ?? [$user->status, 'bg-slate-100'];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $cls }}">{{ $label }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('users.edit', $user) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center px-4 py-10 text-slate-400">Belum ada data pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection
