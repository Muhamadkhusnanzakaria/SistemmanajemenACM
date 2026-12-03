@csrf
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">No. Induk Karyawan</label>
        <input type="text" name="employee_number" value="{{ old('employee_number', $employee->employee_number ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-mono">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Lengkap</label>
        <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $employee->phone ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', optional($employee->birth_date ?? null)->format('Y-m-d')) }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Bergabung</label>
        <input type="date" name="join_date" value="{{ old('join_date', optional($employee->join_date ?? null)->format('Y-m-d')) }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Departemen</label>
        <select name="department_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Pilih —</option>
            @foreach ($departments as $d)
                <option value="{{ $d->id }}" @selected(old('department_id', $employee->department_id ?? null) == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Jabatan</label>
        <select name="position_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Pilih —</option>
            @foreach ($positions as $p)
                <option value="{{ $p->id }}" @selected(old('position_id', $employee->position_id ?? null) == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Atasan Langsung</label>
        <select name="supervisor_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Tidak ada —</option>
            @foreach ($supervisors as $s)
                <option value="{{ $s->id }}" @selected(old('supervisor_id', $employee->supervisor_id ?? null) == $s->id)>{{ $s->full_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status Kepegawaian</label>
        <select name="employment_status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            @php $st = old('employment_status', $employee->employment_status ?? 'active'); @endphp
            <option value="active" @selected($st==='active')>Aktif</option>
            <option value="on_leave" @selected($st==='on_leave')>Cuti</option>
            <option value="resigned" @selected($st==='resigned')>Resign</option>
            <option value="terminated" @selected($st==='terminated')>Diberhentikan</option>
        </select>
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Alamat</label>
        <textarea name="address" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('address', $employee->address ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('employees.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
