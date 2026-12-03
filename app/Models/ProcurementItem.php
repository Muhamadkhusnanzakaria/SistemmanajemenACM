<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementItem extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'procurement_request_id', 'item_name', 'quantity', 'unit',
        'estimated_price', 'vendor_id', 'notes',
    ];

    protected $casts = [
        'estimated_price' => 'decimal:2',
    ];

    public function procurementRequest(): BelongsTo
    {
        return $this->belongsTo(ProcurementRequest::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function subtotal(): float
    {
        return $this->quantity * (float) $this->estimated_price;
    }
}
