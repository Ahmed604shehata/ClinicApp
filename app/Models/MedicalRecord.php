<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{

    use HasFactory;

    //^                      السجل الطبي ينتمي لموعد معين
    //^  السجل الطبي فيه appointment_id ← يجيب بيانات الموعد
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }


    //^                 السجل الطبي ينتمي لدكتور معين
    //^ السجل الطبي فيه doctor_id ← يجيب بيانات الدكتور
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }


    //^ السجل الطبي ينتمي لمريض معين
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

}
