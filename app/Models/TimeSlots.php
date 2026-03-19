<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlots extends Model
{
    use HasFactory;
    protected $fillable = [
        'doctor_profile_id',
        'day_of_week',
        'start_time',
        'end_time',
        'slot_duration',
        'is_available',
        'is_recurring',
        'specific_date',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_recurring' => 'boolean',
        'specific_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    // ===== العلاقات =====

    // تنتمي لدكتور
    public function doctorProfile()
    {
        return $this->belongsTo(DoctorProfile::class);
    }

    // لها مواعيد كثيرة
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
