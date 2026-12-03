<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_number', 'type', 'jenis_kode', 'division_code',
        'subject', 'sender', 'recipient', 'letter_date', 'received_date',
        'description', 'file_path', 'status', 'created_by',
    ];

    protected $casts = [
        'letter_date' => 'date',
        'received_date' => 'date',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dispositions(): HasMany
    {
        return $this->hasMany(Disposition::class);
    }

    public function isIncoming(): bool
    {
        return $this->type === 'incoming';
    }

    public function isOutgoing(): bool
    {
        return $this->type === 'outgoing';
    }

    /**
     * Label status yang enak dibaca, disesuaikan dengan jenis surat
     * (alur surat masuk & surat keluar beda istilah di blueprint).
     */
    public function statusLabel(): string
    {
        $map = [
            'draft' => 'Draft',
            'review' => 'Review',
            'approved' => 'Disetujui',
            'sent' => 'Terkirim',
            'received' => 'Diterima',
            'dispositioned' => 'Didisposisikan',
            'in_progress' => 'Diproses',
            'completed' => 'Selesai',
            'archived' => 'Diarsipkan',
            'rejected' => 'Ditolak',
        ];

        return $map[$this->status] ?? $this->status;
    }
}
