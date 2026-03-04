<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            self::logAuditAction('Tambah', $model);
        });

        static::updated(function ($model) {
            self::logAuditAction('Edit', $model);
        });

        static::deleted(function ($model) {
            self::logAuditAction('Hapus', $model);
        });
    }

    protected static function logAuditAction($action, $model)
    {
        try {
            $user = auth('admin')->user();
            $userId = $user ? $user->id : null;

            // Jangan log jika tidak ada user yang login (misal dari seeder atau command)
            if (!$userId) {
                return;
            }

            // Dapatkan nama tabel/model untuk modul
            $moduleName = class_basename($model);

            // Ambil data sebelum dan sesudah perubahan
            $oldValues = [];
            $newValues = [];

            if ($action === 'Edit') {
                $oldValues = $model->getOriginal();
                $newValues = $model->getChanges();

                // Jangan log kalau nggak ada yang berubah
                if (empty($newValues)) {
                    return;
                }
            } elseif ($action === 'Tambah') {
                $newValues = $model->getAttributes();
            } elseif ($action === 'Hapus') {
                $oldValues = $model->getAttributes();
            }

            AuditLog::create([
                'user_id' => $userId,
                'action' => $action,
                'module' => $moduleName,
                'record_id' => $model->getKey(),
                'old_values' => !empty($oldValues) ? json_encode($oldValues) : null,
                'new_values' => !empty($newValues) ? json_encode($newValues) : null,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent()
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal menyimpan log audit: ' . $e->getMessage());
        }
    }
}
