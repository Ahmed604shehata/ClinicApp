<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancellationPolicy extends Model
{
        use HasFactory;
    // CancellationPolicy.php
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    

}
