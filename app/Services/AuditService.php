<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditService
{
    public static function log($action, $module, $recordId = null, $old = null, $new = null)
    {
        $user = auth('admin')->user();

        AuditLog::create([
            'user_id' => $user ? $user->id : null,
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'old_values' => is_array($old) ? json_encode($old) : $old,
            'new_values' => is_array($new) ? json_encode($new) : $new,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
