<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{

    use HasFactory;
    public function user()
    {
        return $this->belongsTo(User::class, 'doctor_id', 'id');
    }
    public function specialty()
    {
        return $this->belongsTo(Specialty::class, 'doctor_id', 'id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'doctor_id', 'user_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }


    
    

}