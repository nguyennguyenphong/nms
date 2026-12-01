<?php

namespace App\Modules\Admin\Infrastructure\Logging;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLogger
{
    public static function log(array $data): void
    {
        ActivityLog::create([
            'code' => (string) Str::uuid7(),
            'user_id' => Auth::user()?->id ?? null,
            'action' => $data['action'],
            'model_type' => $data['model_type'] ?? null,
            'model_name' => $data['model_name'] ?? null,
            'record_id' => $data['record_id'] ?? $data['model_id'] ?? 0,
            'description' => $data['description'] ?? null,
            'old_values' => $data['old_values'] ?? null,
            'new_values' => $data['new_values'] ?? null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => $data['status'] ?? 'success',
            'error_message' => $data['error_message'] ?? null,
        ]);
    }
}
