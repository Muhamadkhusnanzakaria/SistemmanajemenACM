@csrf
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Karyawan Terkait</label>
        <select name="employee_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Tidak terhubung ke karyawan —</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected(old('employee_id', $user->employee_id ?? null) == $emp->id)>{{ $emp->full_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Status Akun</label>
        <select name="status" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            @php $st = old('status', $user->status ?? 'active'); @endphp
            <option value="active" @selected($st==='active')>Aktif</option>
            <option value="inactive" @selected($st==='inactive')>Nonaktif</option>
            <option value="suspended" @selected($st==='suspended')>Ditangguhkan</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Username</label>
        <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-mono">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">
            Password {{ isset($user) ? '(kosongkan jika tidak ingin mengubah)' : '' }}
        </label>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }}
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
</div>

<label class="block text-xs font-bold uppercase text-slate-500 mt-6 mb-2">Role</label>
<div class="flex flex-wrap gap-2">
    @php $selected = old('roles', $userRoleIds ?? []); @endphp
    @foreach ($roles as $role)
    <label class="flex items-center gap-2 text-sm border border-slate-200 rounded-lg px-3 py-2">
        <input type="checkbox" name="roles[]" value="{{ $role->id }}" @checked(in_array($role->id, $selected)) class="rounded border-slate-300">
        {{ $role->name }}
    </label>
    @endforeach
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
