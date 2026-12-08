<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'phone', 'license_no', 'password', 'role', 'status', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class, 'user_id');
    }

    public function doctor(): HasOne
    {
        return $this->hasOne(Doctor::class, 'user_id');
    }

    public function pharmacy(): HasOne
    {
        return $this->hasOne(Pharmacy::class, 'user_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(PatientAddress::class, 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'patient_id');
    }

    public function prescriptionsAsPatient(): HasMany
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    public function prescriptionsAsDoctor(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function canLogin(): bool
    {
        return $this->status === 'active';
    }

    public function homeRoute(): string
    {
        return match ($this->role) {
            'patient' => 'patient.home',
            'doctor' => 'doctor.dashboard',
            'pharmacy' => 'pharmacy.dashboard',
            'admin' => 'admin.dashboard',
            default => 'landing',
        };
    }
}
