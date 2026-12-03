<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProcurementRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_number', 'requester_id', 'department_id', 'purpose',
        'total_estimate', 'status', 'request_id',
    ];

    protected $casts = [
        'total_estimate' => 'decimal:2',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'requester_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProcurementItem::class);
    }

    public function statusLabel(): string
    {
        $map = [
            'draft' => 'Draft', 'submitted' => 'Diajukan', 'in_review' => 'Dalam Review',
            'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'returned' => 'Dikembalikan',
            'purchasing' => 'Proses Pembelian', 'completed' => 'Selesai',
        ];

        return $map[$this->status] ?? $this->status;
    }
}
