<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    // Sesuai blueprint, tabel ini tidak punya kolom updated_at.
    public $timestamps = false;

    protected $fillable = [
        'employee_id', 'leave_type', 'start_date', 'end_date', 'reason', 'status', 'request_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $leave) {
            $leave->created_at = $leave->created_at ?? now();
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    public function totalDays(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}
