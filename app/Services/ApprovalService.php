<?php

namespace App\Services;

use App\Models\ApprovalStep;
use App\Models\LeaveRequest;
use App\Models\ProcurementRequest;
use App\Models\Request as RequestModel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Approval Engine terpusat (blueprint pasal 11).
 *
 * Prinsipnya: modul apa pun (cuti, pengadaan, pengeluaran, surat, dst.)
 * cukup membuat satu baris di tabel `requests`, lalu memanggil
 * ApprovalService::submit() — service inilah yang menentukan siapa saja
 * approver-nya dan urutannya, membuat approval_steps, mengirim notifikasi,
 * dan mencatat audit log. Modul tidak perlu menulis ulang logika approval.
 *
 *   Request -> Approval Engine -> Notification -> Audit Log
 */
class ApprovalService
{
    public function __construct(
        private NotificationService $notifier,
        private AuditLogService $auditLog,
    ) {
    }

    /**
     * Membuat nomor pengajuan otomatis: REQ/{urut}/{bulan romawi}/{tahun}.
     * Urut dihitung ulang tiap tahun, sama prinsipnya dengan nomor surat.
     */
    public function generateRequestNumber(): string
    {
        $romanMonths = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'];
        $now = Carbon::now();
        $count = RequestModel::whereYear('created_at', $now->year)->count();
        $urut = str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);

        return "REQ/{$urut}/{$romanMonths[$now->month]}/{$now->year}";
    }

    /**
     * Menentukan urutan approver berdasarkan jenis pengajuan.
     * Tambahkan jenis baru di sini kalau ada modul lain yang pakai
     * approval engine ini.
     *
     * @return User[] daftar approver terurut, duplikat & yang tanpa akun login dilewati.
     */
    public function determineApprovers(RequestModel $request): array
    {
        $approvers = match ($request->request_type) {
            'leave' => $this->leaveApprovers($request),
            'procurement' => $this->procurementApprovers($request),
            default => $this->defaultApprovers($request),
        };

        // Buang null (approver yang tidak ketemu akun login-nya) & duplikat.
        $approvers = array_values(array_filter($approvers));
        $seen = [];
        $unique = [];
        foreach ($approvers as $user) {
            if (! isset($seen[$user->id])) {
                $seen[$user->id] = true;
                $unique[] = $user;
            }
        }

        return $unique;
    }

    private function leaveApprovers(RequestModel $request): array
    {
        $employee = $request->requester;
        $supervisorUser = $employee?->supervisor?->user;
        $directorUser = User::whereHas('roles', fn ($q) => $q->where('name', 'Director'))->first();

        return [$supervisorUser, $directorUser];
    }

    /**
     * Alur Pengadaan sesuai blueprint: Staff -> Atasan -> Director -> Finance.
     * Setelah lolos Finance, request berstatus 'approved' dan siap masuk
     * tahap Pembelian (lihat ProcurementRequestController::markPurchasing()).
     */
    private function procurementApprovers(RequestModel $request): array
    {
        $employee = $request->requester;
        $supervisorUser = $employee?->supervisor?->user;
        $directorUser = User::whereHas('roles', fn ($q) => $q->where('name', 'Director'))->first();
        $financeUser = User::whereHas('roles', fn ($q) => $q->where('name', 'Finance'))->first();

        return [$supervisorUser, $directorUser, $financeUser];
    }

    private function defaultApprovers(RequestModel $request): array
    {
        // Fallback generik untuk jenis pengajuan yang belum diatur khusus:
        // langsung ke Director.
        $directorUser = User::whereHas('roles', fn ($q) => $q->where('name', 'Director'))->first();

        return [$directorUser];
    }

    /**
     * Submit / resubmit pengajuan: bangun ulang approval_steps dari awal,
     * set status jadi 'in_review', dan beri notifikasi ke approver pertama.
     */
    public function submit(RequestModel $request, User $actor): void
    {
        $approvers = $this->determineApprovers($request);

        if (empty($approvers)) {
            throw new \RuntimeException(
                'Tidak ditemukan approver untuk pengajuan ini. Pastikan atasan/Director/Finance sudah punya akun pengguna.'
            );
        }

        DB::transaction(function () use ($request, $approvers) {
            // Hapus approval_steps lama kalau ini resubmit (misal setelah "returned").
            $request->approvalSteps()->delete();

            foreach ($approvers as $index => $approver) {
                ApprovalStep::create([
                    'request_id' => $request->id,
                    'step_order' => $index + 1,
                    'approver_id' => $approver->id,
                    'status' => 'pending',
                ]);
            }

            $request->update(['status' => 'in_review']);
            $this->syncReferenceStatus($request);
        });

        $firstApprover = $approvers[0];
        $this->notifier->notify(
            $firstApprover,
            'Pengajuan Menunggu Persetujuan',
            "{$request->requester->full_name} mengajukan \"{$request->title}\" ({$request->request_number}) dan menunggu persetujuan Anda.",
            'approval',
            'request',
            $request->id,
        );

        $this->auditLog->log($actor, 'submitted', 'request', 'request', $request->id, null, ['status' => 'in_review']);
    }

    /**
     * Approver mengambil keputusan atas SATU approval step.
     * $decision: 'approved' | 'rejected' | 'returned'
     */
    public function decide(ApprovalStep $step, string $decision, ?string $note, User $actor): void
    {
        if (! in_array($decision, ['approved', 'rejected', 'returned'], true)) {
            throw new \InvalidArgumentException('Keputusan tidak valid.');
        }
        if ($step->status !== 'pending') {
            throw new \RuntimeException('Step approval ini sudah diproses sebelumnya.');
        }
        if ($step->approver_id !== $actor->id) {
            throw new \RuntimeException('Anda bukan approver untuk step ini.');
        }

        $request = $step->request;
        $oldStatus = $request->status;

        DB::transaction(function () use ($step, $decision, $note, $request) {
            $step->update([
                'status' => $decision,
                'note' => $note,
                'approved_at' => now(),
            ]);

            if ($decision === 'approved') {
                $nextStep = $request->approvalSteps()->where('status', 'pending')
                    ->where('step_order', '>', $step->step_order)->orderBy('step_order')->first();

                if ($nextStep) {
                    // Masih ada approver berikutnya — request tetap 'in_review'.
                    $this->notifier->notify(
                        $nextStep->approver,
                        'Pengajuan Menunggu Persetujuan',
                        "{$request->requester->full_name} mengajukan \"{$request->title}\" ({$request->request_number}) dan menunggu persetujuan Anda.",
                        'approval',
                        'request',
                        $request->id,
                    );
                } else {
                    // Ini step terakhir — pengajuan resmi disetujui.
                    $request->update(['status' => 'approved']);
                    $this->syncReferenceStatus($request);
                    $this->notifier->notify(
                        $request->requester->user,
                        'Pengajuan Disetujui',
                        "Pengajuan \"{$request->title}\" ({$request->request_number}) telah disetujui.",
                        'approval',
                        'request',
                        $request->id,
                    );
                }
            } else {
                // rejected / returned -> hentikan alur, skip semua step yang masih pending.
                $request->approvalSteps()->where('status', 'pending')->update(['status' => 'skipped']);
                $request->update(['status' => $decision]);
                $this->syncReferenceStatus($request);

                $label = $decision === 'rejected' ? 'ditolak' : 'dikembalikan untuk direvisi';
                $this->notifier->notify(
                    $request->requester->user,
                    'Pengajuan ' . ($decision === 'rejected' ? 'Ditolak' : 'Dikembalikan'),
                    "Pengajuan \"{$request->title}\" ({$request->request_number}) {$label}." . ($note ? " Catatan: {$note}" : ''),
                    'approval',
                    'request',
                    $request->id,
                );
            }
        });

        $this->auditLog->log(
            $actor, $decision, 'request', 'request', $request->id,
            ['status' => $oldStatus], ['status' => $request->fresh()->status]
        );
    }

    /**
     * Sinkronkan status ke tabel detail modul (leave_requests,
     * procurement_requests, dst.) supaya tidak perlu join ke tabel requests
     * tiap kali menampilkan daftar pengajuan per modul.
     */
    private function syncReferenceStatus(RequestModel $request): void
    {
        if ($request->reference_type === 'leave' && $request->reference_id) {
            LeaveRequest::where('id', $request->reference_id)->update(['status' => $request->status]);
        }

        if ($request->reference_type === 'procurement' && $request->reference_id) {
            ProcurementRequest::where('id', $request->reference_id)->update(['status' => $request->status]);
        }
    }
}
