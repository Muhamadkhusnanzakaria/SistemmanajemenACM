<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_code', 'company_name', 'contact_person', 'email', 'phone',
        'address', 'industry', 'status', 'notes',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function statusLabel(): string
    {
        return ['prospect' => 'Prospek', 'active' => 'Aktif', 'inactive' => 'Tidak Aktif'][$this->status] ?? $this->status;
    }
}
