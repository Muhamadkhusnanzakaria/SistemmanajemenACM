<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

/**
 * Service pengirim notifikasi in-app. Disiapkan supaya nanti gampang
 * dikembangkan ke email/WhatsApp (blueprint pasal 9) tanpa mengubah
 * pemanggilnya — cukup ganti isi method notify() di sini.
 */
class NotificationService
{
    public function notify(
        User $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $referenceType = null,
        ?int $referenceId = null,
    ): Notification {
        return Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }
}
