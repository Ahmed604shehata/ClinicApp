<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{


    use HasFactory;

    //^ الموعد ينتمي لمريض معين
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }




    //^ الموعد له سجل طبي واحد فقط
    //^ موعد واحد = سجل طبي واحد بس
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }




    //^ موعد واحد = سجل طبي واحد بس 
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }




    //^ الموعد له دفعة واحدة فقط
    //^ موعد واحد = دفعة واحدة بس   
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }



    //^ الموعد له تقييم واحد فقط
    //^ موعد واحد = تقييم واحد بس
    public function review()
    {
        return $this->hasOne(Review::class);
    }


    public function cancellationPolicy()
    {
        return $this->hasOne(CancellationPolicy::class);
    }


}


