<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
        'phone',
    ];

    public function doctorProfile()
    {
        return $this->hasOne(DoctorProfile::class, 'doctor_id', 'id')->withDefault();
    }

    public function patientProfile()
    {
        return $this->hasOne(PatientProfile::class, 'doctor_id', 'id')->withDefault();
    }

    public function notification()
    {
        return $this->hasMany(Notification::class);
    }

    public function appointmentsAsDoctor()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function appointmentsAsPatient()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }
    public function paymentMethods()
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function cancellationPolicies()
    {
        return $this->hasMany(CancellationPolicy::class, 'cancelled_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function searchHistories()
    {
        return $this->hasMany(SearchHistory::class);
    }

    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function otpCodes()
    {
        return $this->hasMany(OtpCode::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'message_id');
    }


    // User.php (كمريض)
    public function patientConversations()
    {
        return $this->hasMany(Conversation::class, 'patient_id');
    }

    // User.php (كدكتور)
    public function doctorConversations()
    {
        return $this->hasMany(Conversation::class, 'doctor_id');
    }


    // User.php
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteDoctors()
    {
        return $this->belongsToMany(DoctorProfile::class, 'favorites');
    }










    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
