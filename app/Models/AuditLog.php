<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'module',
        'record_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'user_id');
    }
}
