<?php

namespace App\Http\Controllers;

use App\Models\Disposition;
use App\Models\Letter;
use Illuminate\Http\Request;

class DispositionController extends Controller
{
    public function store(Request $request, Letter $letter)
    {
        if (! $letter->isIncoming()) {
            return back()->with('error', 'Disposisi hanya berlaku untuk surat masuk.');
        }

        $data = $request->validate([
            'to_user_id' => ['required', 'exists:users,id'],
            'instruction' => ['required', 'string'],
            'deadline' => ['nullable', 'date'],
        ]);

        $data['letter_id'] = $letter->id;
        $data['from_user_id'] = auth()->id();
        $data['status'] = 'pending';

        Disposition::create($data);

        if ($letter->status === 'received') {
            $letter->update(['status' => 'dispositioned']);
        }

        return back()->with('success', 'Disposisi berhasil dibuat.');
    }

    public function update(Request $request, Disposition $disposition)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $data['completed_at'] = $data['status'] === 'completed' ? now() : null;
        $disposition->update($data);

        // Kalau semua disposisi surat ini sudah selesai, tandai surat "in_progress" -> bisa diselesaikan manual lewat tombol Selesai.
        if ($data['status'] === 'in_progress' && $disposition->letter->status === 'dispositioned') {
            $disposition->letter->update(['status' => 'in_progress']);
        }

        return back()->with('success', 'Status disposisi berhasil diperbarui.');
    }

    public function destroy(Disposition $disposition)
    {
        $disposition->delete();

        return back()->with('success', 'Disposisi berhasil dihapus.');
    }
}
