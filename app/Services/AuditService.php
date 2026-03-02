<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditService
{
    public static function log($action, $module, $recordId=null, $old=null, $new=null)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
