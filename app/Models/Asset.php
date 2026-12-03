<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'asset_code', 'name', 'category_id', 'purchase_date', 'purchase_price',
        'condition', 'location', 'status', 'serial_number',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $asset) {
            $asset->created_at = $asset->created_at ?? now();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class)->latest('assigned_date');
    }

    /**
     * Assignment yang sedang berjalan (belum returned_date).
     */
    public function currentAssignment(): ?AssetAssignment
    {
        return $this->assignments->firstWhere('returned_date', null);
    }

    public function conditionLabel(): string
    {
        return ['baru' => 'Baru', 'baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'][$this->condition] ?? $this->condition;
    }

    public function statusLabel(): string
    {
        return ['available' => 'Tersedia', 'in_use' => 'Dipakai', 'maintenance' => 'Maintenance', 'disposed' => 'Dilepas'][$this->status] ?? $this->status;
    }
}
