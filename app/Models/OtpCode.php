<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    // OtpCode.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
