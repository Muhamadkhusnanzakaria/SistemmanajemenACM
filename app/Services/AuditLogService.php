<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

/**
 * Service khusus pencatatan Audit Log, dipakai oleh service/controller lain
 * (ApprovalService, dan bisa dipanggil dari modul manapun) supaya logika
 * pencatatan log tidak diduplikasi di banyak tempat.
 */
class AuditLogService
{
    public function log(
        ?User $actor,
        string $action,
        string $module,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?array $oldData = null,
        ?array $newData = null,
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $actor?->id,
            'action' => $action,
            'module' => $module,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'old_data' => $oldData,
            'new_data' => $newData,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
