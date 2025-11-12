<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;

class DoctorsController extends Controller
{
    public function index()
    {
        $doctorId = Auth::user()->doctor->id;
        $totalPatients = Appointment::where('doctor_id', $doctorId)
            ->distinct('patient_id')
            ->count('patient_id');
        $totalAppointments = Appointment::where('doctor_id', $doctorId)->count();
        $todayAppointments = Appointment::where('doctor_id', $doctorId)->whereDate('appointment_date', today())->count();
        $recentAppointments = Appointment::where('doctor_id', $doctorId)->latest()->paginate(8);
        return view('doctor.home', compact('totalPatients', 'totalAppointments', 'todayAppointments', 'recentAppointments'));
    }
}
