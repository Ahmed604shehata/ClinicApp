<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    use HasFactory;
    public function doctors()
    {
        return $this->hasMany(DoctorProfile::class, 'doctor_id', 'id');
    }


}

