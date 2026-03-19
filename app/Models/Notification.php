<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    public function user_notification()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
