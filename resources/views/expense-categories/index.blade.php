@extends('layouts.app')
@section('title', 'Kategori Pengeluaran')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-6">Kategori Pengeluaran</h1>

<div class="grid grid-cols-3 gap-6">
    <div class="col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="text-left px-4 py-3">Nama</th>
                    <th class="text-left px-4 py-3">Deskripsi</th>
                    <th class="text-left px-4 py-3">Jml. Transaksi</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($categories as $cat)
                <tr>
                    <td class="px-4 py-3">
                        <input type="text" name="name" form="edit-ecat-{{ $cat->id }}" value="{{ $cat->name }}"
                               class="w-full border border-transparent hover:border-slate-300 focus:border-navy-700 rounded px-2 py-1 text-sm font-semibold">
                    </td>
                    <td class="px-4 py-3">
                        <input type="text" name="description" form="edit-ecat-{{ $cat->id }}" value="{{ $cat->description }}"
                               class="w-full border border-transparent hover:border-slate-300 focus:border-navy-700 rounded px-2 py-1 text-sm text-slate-500">
                    </td>
                    <td class="px-4 py-3 font-mono">{{ $cat->expense_transactions_count }}</td>
                    <td class="px-4 py-3">
                        <select name="status" form="edit-ecat-{{ $cat->id }}" class="text-xs border border-slate-300 rounded-lg px-2 py-1">
                            <option value="active" @selected($cat->status==='active')>Aktif</option>
                            <option value="inactive" @selected($cat->status==='inactive')>Nonaktif</option>
                        </select>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <button form="edit-ecat-{{ $cat->id }}" class="text-navy-800 font-semibold hover:underline text-xs">Simpan</button>
                        <button form="delete-ecat-{{ $cat->id }}" onclick="return confirm('Hapus kategori ini?')" class="text-red-600 font-semibold hover:underline text-xs">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center px-4 py-10 text-slate-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $categories->links() }}</div>

        @foreach ($categories as $cat)
            <form id="edit-ecat-{{ $cat->id }}" action="{{ route('expense-categories.update', $cat) }}" method="POST" class="hidden">@csrf @method('PUT')</form>
            <form id="delete-ecat-{{ $cat->id }}" action="{{ route('expense-categories.destroy', $cat) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
        @endforeach
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 h-fit">
        <h3 class="text-sm font-bold text-navy-900 mb-3">Tambah Kategori</h3>
        <form action="{{ route('expense-categories.store') }}" method="POST">
            @csrf
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama</label>
            <input type="text" name="name" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm mb-3"></textarea>
            <button class="w-full bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold px-4 py-2 rounded-lg">Tambah</button>
        </form>
    </div>
</div>
@endsection
