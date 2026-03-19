<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
        use HasFactory;
    // AuditLog.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
