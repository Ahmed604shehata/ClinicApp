<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // PaymentMethod.php
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
