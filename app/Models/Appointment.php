<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['doctor_id', 'patient_id', 'appointment_date', 'appointment_time', 'status', 'notes'];
    protected $casts = [
        'appointment_time' => 'datetime',
        'appointment_date' => 'date'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

}
