<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number', 'client_id', 'project_id', 'invoice_date', 'due_date',
        'subtotal', 'tax', 'total', 'status', 'file_path', 'created_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function incomeTransactions(): HasMany
    {
        return $this->hasMany(IncomeTransaction::class);
    }

    public function totalPaid(): string
    {
        return (string) $this->incomeTransactions->sum('amount');
    }

    public function remaining(): float
    {
        return max(0, (float) $this->total - (float) $this->totalPaid());
    }

    public function isOverdue(): bool
    {
        return $this->status === 'sent' && $this->due_date->isPast();
    }

    public function statusLabel(): string
    {
        return ['draft' => 'Draft', 'sent' => 'Terkirim', 'paid' => 'Lunas', 'cancelled' => 'Dibatalkan'][$this->status] ?? $this->status;
    }
}
