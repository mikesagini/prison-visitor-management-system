<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public static function create($adminId, $type, $message, $prisonerId = null, $visitId = null)
    {
        return Notification::create([
            'admin_id' => $adminId,
            'type' => $type,
            'message' => $message,
            'prisoner_id' => $prisonerId,
            'visit_id' => $visitId,
        ]);
    }
}