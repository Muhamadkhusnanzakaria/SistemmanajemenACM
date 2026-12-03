<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentCategory extends Model
{
    use HasFactory;

    // Sesuai blueprint, tabel ini tidak punya kolom updated_at.
    public $timestamps = false;

    protected $fillable = ['name', 'description'];

    protected $attributes = [];

    protected static function booted(): void
    {
        static::creating(function (self $category) {
            $category->created_at = $category->created_at ?? now();
        });
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'category_id');
    }
}
