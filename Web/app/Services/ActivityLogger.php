<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ActivityLogger
{
    public static function log(
        string $actionType,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $referenceCode = null,
        ?array $beforeData = null,
        ?array $afterData = null,
        ?string $reason = null
    ): void {
        if (!Schema::hasTable('activity_logs')) {
            return;
        }

        $user = Auth::user();

        ActivityLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->full_name ?? 'Hệ thống',
            'role_slug' => $user?->role?->slug ?? 'system',
            'role_name' => $user?->role?->name ?? 'Hệ thống',
            'action_type' => $actionType,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'reference_code' => $referenceCode,
            'before_data' => $beforeData,
            'after_data' => $afterData,
            'reason' => $reason,
            'ip_address' => request()?->ip(),
        ]);
    }
}
