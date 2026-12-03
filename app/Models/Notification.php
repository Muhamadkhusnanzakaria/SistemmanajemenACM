<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model notifikasi milik aplikasi ini sendiri (tabel 'notifications' custom
 * sesuai blueprint) — BUKAN sistem database notification bawaan Laravel
 * (Illuminate\Notifications). Sengaja dibuat sendiri karena skema kolomnya
 * mengikuti definisi di blueprint, bukan skema default Laravel.
 */
class Notification extends Model
{
    use HasFactory;

    // Sesuai blueprint, tabel ini tidak punya kolom updated_at.
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'title', 'message', 'type', 'reference_type', 'reference_id', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $notif) {
            $notif->created_at = $notif->created_at ?? now();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isRead(): bool
    {
        return ! is_null($this->read_at);
    }
}
