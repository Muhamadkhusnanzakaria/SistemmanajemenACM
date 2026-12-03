<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code', 'client_id', 'name', 'description', 'project_manager_id',
        'start_date', 'deadline', 'budget', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'date',
        'budget' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'project_manager_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function statusLabel(): string
    {
        $map = [
            'planning' => 'Perencanaan', 'in_progress' => 'Berjalan', 'review' => 'Review',
            'revision' => 'Revisi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
        ];

        return $map[$this->status] ?? $this->status;
    }

    /**
     * Progres task sederhana (persentase task berstatus 'done').
     */
    public function progressPercent(): int
    {
        $total = $this->tasks->count();
        if ($total === 0) {
            return 0;
        }
        $done = $this->tasks->where('status', 'done')->count();

        return (int) round(($done / $total) * 100);
    }

    /**
     * Apakah karyawan tertentu terlibat di project ini (PM atau anggota tim).
     */
    public function hasMember(int $employeeId): bool
    {
        return $this->project_manager_id === $employeeId
            || $this->members->contains('employee_id', $employeeId);
    }
}
