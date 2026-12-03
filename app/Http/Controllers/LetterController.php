<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Services\LetterNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LetterController extends Controller
{
    public function __construct(private LetterNumberService $numberService)
    {
    }

    public function index(Request $request)
    {
        $type = $request->query('type', 'outgoing'); // default tab: Surat Keluar

        $letters = Letter::with(['creator', 'dispositions'])
            ->where('type', $type)
            ->when($request->search, function ($q, $search) {
                $q->where('subject', 'like', "%{$search}%")
                    ->orWhere('letter_number', 'like', "%{$search}%")
                    ->orWhere('sender', 'like', "%{$search}%")
                    ->orWhere('recipient', 'like', "%{$search}%");
            })
            ->latest('letter_date')
            ->paginate(15)
            ->withQueryString();

        return view('letters.index', compact('letters', 'type'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'outgoing');

        return view('letters.create', compact('type'));
    }

    public function store(Request $request)
    {
        $type = $request->input('type', 'outgoing');
        $data = $this->validated($request, $type);

        if (isset($data['file'])) {
            $data['file_path'] = $data['file']->store('letters', 'public');
            unset($data['file']);
        }

        $data['created_by'] = auth()->id();
        $data['status'] = $type === 'incoming' ? 'received' : 'draft';

        $letter = Letter::create($data);

        return redirect()->route('letters.index', ['type' => $type])
            ->with('success', 'Surat berhasil dicatat.');
    }

    public function show(Letter $letter)
    {
        $letter->load(['dispositions.fromUser', 'dispositions.toUser', 'creator']);

        return view('letters.show', compact('letter'));
    }

    public function edit(Letter $letter)
    {
        return view('letters.edit', compact('letter'));
    }

    public function update(Request $request, Letter $letter)
    {
        $data = $this->validated($request, $letter->type, $letter->id);

        if (isset($data['file'])) {
            if ($letter->file_path) {
                Storage::disk('public')->delete($letter->file_path);
            }
            $data['file_path'] = $data['file']->store('letters', 'public');
            unset($data['file']);
        }

        $letter->update($data);

        return redirect()->route('letters.index', ['type' => $letter->type])
            ->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Letter $letter)
    {
        if ($letter->file_path) {
            Storage::disk('public')->delete($letter->file_path);
        }
        $type = $letter->type;
        $letter->delete();

        return redirect()->route('letters.index', ['type' => $type])
            ->with('success', 'Surat berhasil dihapus.');
    }

    /**
     * Alur Surat Keluar: Draft -> Review -> [approve] Director approval -> Nomor surat -> Dikirim -> Arsip.
     * Nomor surat baru dibuat di sini (bukan saat draft), sesuai blueprint.
     */
    public function approve(Letter $letter)
    {
        if (! $letter->isOutgoing()) {
            return back()->with('error', 'Hanya surat keluar yang melalui proses approval nomor surat.');
        }
        if ($letter->letter_number) {
            return back()->with('error', 'Surat ini sudah memiliki nomor surat.');
        }

        $letter->letter_number = $this->numberService->generate($letter);
        $letter->status = 'approved';
        $letter->save();

        return back()->with('success', "Surat disetujui. Nomor surat: {$letter->letter_number}");
    }

    public function send(Letter $letter)
    {
        if ($letter->status !== 'approved') {
            return back()->with('error', 'Surat harus disetujui (memiliki nomor surat) sebelum dikirim.');
        }
        $letter->update(['status' => 'sent']);

        return back()->with('success', 'Surat ditandai sudah dikirim.');
    }

    public function complete(Letter $letter)
    {
        $letter->update(['status' => 'completed']);

        return back()->with('success', 'Surat ditandai selesai ditindaklanjuti.');
    }

    public function archive(Letter $letter)
    {
        $letter->update(['status' => 'archived']);

        return back()->with('success', 'Surat berhasil diarsipkan.');
    }

    private function validated(Request $request, string $type, ?int $ignoreId = null): array
    {
        $rules = [
            'type' => ['required', 'in:incoming,outgoing'],
            'subject' => ['required', 'string', 'max:255'],
            'letter_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ];

        if ($type === 'incoming') {
            $rules['sender'] = ['required', 'string', 'max:255'];
            $rules['received_date'] = ['required', 'date'];
        } else {
            $rules['recipient'] = ['required', 'string', 'max:255'];
            $rules['jenis_kode'] = ['required', 'in:SP,SPK,ST,SK,SKET,SU,SPB,ND,UM'];
            $rules['division_code'] = ['required', 'in:DIR,OPS,KRP,SEK'];
        }

        return $request->validate($rules);
    }
}
