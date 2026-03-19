<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //^ كل دفع يخص حجز واحد
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    //^ كل دفع يخص مريض واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //^ البطاقة المستخدمة في الدفع
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }


}
