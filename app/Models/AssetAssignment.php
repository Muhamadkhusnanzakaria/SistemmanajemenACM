<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetAssignment extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'asset_id', 'employee_id', 'assigned_date', 'returned_date',
        'condition_before', 'condition_after', 'notes',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'returned_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $assignment) {
            $assignment->created_at = $assignment->created_at ?? now();
        });
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function isActive(): bool
    {
        return is_null($this->returned_date);
    }
}
