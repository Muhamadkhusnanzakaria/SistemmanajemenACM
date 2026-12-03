<?php

namespace App\Http\Controllers;

use App\Models\ApprovalStep;
use App\Services\ApprovalService;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function __construct(private ApprovalService $approvalService)
    {
    }

    /**
     * Daftar approval_steps yang menunggu keputusan dari pengguna yang login.
     */
    public function index()
    {
        $steps = ApprovalStep::with(['request.requester'])
            ->where('approver_id', auth()->id())
            ->where('status', 'pending')
            ->orderBy('created_at')
            ->paginate(15);

        return view('approvals.index', compact('steps'));
    }

    public function decide(Request $request, ApprovalStep $approvalStep)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected,returned'],
            'note' => ['nullable', 'string'],
        ]);

        try {
            $this->approvalService->decide($approvalStep, $data['decision'], $data['note'] ?? null, auth()->user());
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('approvals.index')->with('success', 'Keputusan berhasil disimpan.');
    }
}
