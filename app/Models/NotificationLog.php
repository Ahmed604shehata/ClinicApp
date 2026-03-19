<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    // NotificationLog.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
