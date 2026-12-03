<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * NB: nama class ini "Request", sama seperti Illuminate\Http\Request bawaan
 * Laravel. Saat dipakai di controller, wajib di-alias, contoh:
 *   use App\Models\Request as RequestModel;
 */
class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number', 'request_type', 'title', 'description',
        'requester_id', 'status', 'priority', 'reference_type', 'reference_id',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'requester_id');
    }

    public function approvalSteps(): HasMany
    {
        return $this->hasMany(ApprovalStep::class)->orderBy('step_order');
    }

    public function leaveRequest(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function statusLabel(): string
    {
        $map = [
            'draft' => 'Draft', 'submitted' => 'Diajukan', 'in_review' => 'Dalam Review',
            'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'returned' => 'Dikembalikan',
            'completed' => 'Selesai',
        ];

        return $map[$this->status] ?? $this->status;
    }

    /**
     * Step approval yang sedang aktif (paling kecil step_order yang masih pending).
     */
    public function currentStep(): ?ApprovalStep
    {
        return $this->approvalSteps->firstWhere('status', 'pending');
    }
}
