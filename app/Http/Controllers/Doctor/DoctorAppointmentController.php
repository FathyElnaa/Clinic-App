<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DoctorAppointmentController extends Controller
{
    public function index()
    {
        $doctor = Auth::user()->doctor;

        $appointments = $doctor->appointments()->with('patient') // علشان تجيب بيانات المريض المرتبط بالموعد
            ->latest()
            ->paginate(10);

        return view('doctor.appointment.index', compact('appointments'));
    }

    public function complete(Appointment $appointment)
    {
        $doctor = Auth::user()->doctor;

        // تأكد أن الموعد ينتمي للطبيب الحالي
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'Unauthorized action.');
        }

        $appointment->status = 'completed';
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment marked as completed.');
    }

    public function cancel(Appointment $appointment)
    {
        $doctor = Auth::user()->doctor;

        // تأكد أن الموعد ينتمي للطبيب الحالي
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'Unauthorized action.');
        }

        $appointment->status = 'canceled';
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment canceled successfully.');
    }
}
