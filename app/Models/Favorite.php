<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    // Favorite.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function doctorProfile()
    {
        return $this->belongsTo(DoctorProfile::class);
    }

}
