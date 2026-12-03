@extends('layouts.app')
@section('title', 'Role & Permission')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-extrabold text-navy-900">Role & Permission</h1>
        <p class="text-sm text-slate-500">Permission berbentuk <code>module.action</code>, bebas di-assign ke role apa pun.</p>
    </div>
    <a href="{{ route('roles.create') }}" class="bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">+ Tambah Role</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="text-left px-4 py-3">Nama Role</th>
                <th class="text-left px-4 py-3">Deskripsi</th>
                <th class="text-left px-4 py-3">Jml. Permission</th>
                <th class="text-left px-4 py-3">Jml. Pengguna</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($roles as $role)
            <tr>
                <td class="px-4 py-3 font-semibold text-navy-900">
                    {{ $role->name }}
                    @if ($role->name === 'Super Admin')
                        <span class="ml-1 text-[10px] font-bold bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full align-middle">Semua akses</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-slate-500">{{ $role->description }}</td>
                <td class="px-4 py-3 font-mono">{{ $role->permissions_count }}</td>
                <td class="px-4 py-3 font-mono">{{ $role->users_count }}</td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('roles.edit', $role) }}" class="text-navy-800 font-semibold hover:underline">Edit</a>
                    @if ($role->name !== 'Super Admin')
                    <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline" onsubmit="return confirm('Hapus role ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada data role.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $roles->links() }}</div>
@endsection
