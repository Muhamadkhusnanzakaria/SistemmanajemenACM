@csrf
<div class="grid grid-cols-2 gap-4 mb-6">
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Role</label>
        <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
        <input type="text" name="description" value="{{ old('description', $role->description ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
</div>

<label class="block text-xs font-bold uppercase text-slate-500 mb-2">Permission</label>
<div class="grid grid-cols-2 gap-3">
    @php $selected = old('permissions', $rolePermissionIds ?? []); @endphp
    @foreach ($permissions as $module => $items)
    <div class="border border-slate-200 rounded-lg p-3">
        <div class="text-xs font-bold uppercase text-navy-800 mb-2">{{ $module }}</div>
        <div class="space-y-1">
            @foreach ($items as $perm)
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                       @checked(in_array($perm->id, $selected))
                       class="rounded border-slate-300">
                {{ $perm->action }}
                <span class="text-slate-400 font-mono text-xs">({{ $perm->name }})</span>
            </label>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('roles.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
