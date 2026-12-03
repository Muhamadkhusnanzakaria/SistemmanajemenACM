@extends('layouts.app')
@section('title', 'Buat Pengajuan')

@section('content')
<h1 class="text-xl font-extrabold text-navy-900 mb-2">Buat Pengajuan</h1>
<p class="text-sm text-slate-500 mb-6">Saat ini tersedia jenis pengajuan <b>Cuti / Izin</b>. Jenis lain (pengadaan, reimburse, dll.) menyusul di phase berikutnya, memakai alur approval yang sama.</p>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 max-w-xl">
    <form action="{{ route('requests.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jenis Cuti / Izin</label>
            <select name="leave_type" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="Cuti Tahunan">Cuti Tahunan</option>
                <option value="Cuti Sakit">Cuti Sakit</option>
                <option value="Izin Keperluan Pribadi">Izin Keperluan Pribadi</option>
                <option value="Cuti Melahirkan">Cuti Melahirkan</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>
        <div class="mb-5">
            <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alasan</label>
            <textarea name="reason" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"></textarea>
        </div>

        <div class="bg-slate-50 border border-dashed border-slate-300 rounded-lg p-3 text-xs text-slate-500 mb-5">
            Pengajuan ini akan otomatis dikirim ke atasan langsung kamu, lalu ke Director untuk persetujuan akhir.
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('requests.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Kirim Pengajuan</button>
        </div>
    </form>
</div>
@endsection
