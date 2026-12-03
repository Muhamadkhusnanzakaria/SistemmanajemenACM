<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name', 'contact_person', 'phone', 'email', 'address', 'tax_number', 'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $vendor) {
            $vendor->created_at = $vendor->created_at ?? now();
        });
    }

    public function procurementItems(): HasMany
    {
        return $this->hasMany(ProcurementItem::class);
    }
}
