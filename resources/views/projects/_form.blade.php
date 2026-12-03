@csrf
<div class="grid grid-cols-2 gap-4">
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Nama Project</label>
        <input type="text" name="name" value="{{ old('name', $project->name ?? '') }}" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Client</label>
        <select name="client_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Pilih —</option>
            @foreach ($clients as $c)
                <option value="{{ $c->id }}" @selected(old('client_id', $project->client_id ?? request('client_id')) == $c->id)>{{ $c->company_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Project Manager</label>
        <select name="project_manager_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <option value="">— Pilih —</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected(old('project_manager_id', $project->project_manager_id ?? null) == $emp->id)>{{ $emp->full_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Tanggal Mulai</label>
        <input type="date" name="start_date" value="{{ old('start_date', optional($project->start_date ?? null)->format('Y-m-d')) }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deadline</label>
        <input type="date" name="deadline" value="{{ old('deadline', optional($project->deadline ?? null)->format('Y-m-d')) }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Budget (Rp)</label>
        <input type="number" step="1000" min="0" name="budget" value="{{ old('budget', $project->budget ?? '') }}"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
    </div>
    <div class="col-span-2">
        <label class="block text-xs font-bold uppercase text-slate-500 mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $project->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('projects.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-800 hover:bg-navy-700 text-white text-sm font-bold">Simpan</button>
</div>
