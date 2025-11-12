<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Notifications\NewAppointmentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientAppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('patient_id', Auth::id())->latest()->paginate(5);

        return view('clinic.appointment.index', compact('appointments'));
    }

    public function create(Doctor $doctor)
    {
        return view('clinic.appointment.create', compact('doctor'));
    }

    public function store(Request $request, Doctor $doctor)
    {
        $request->validate([
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);

        $appointment = Appointment::create([
            'doctor_id' => $doctor->id,
            'patient_id' => Auth::id(),
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status' => 'scheduled',
            'notes' => $request->notes,
        ]);

        $doctorUser = $doctor->user;
        $doctorUser->notify(new NewAppointmentNotification($appointment));

        return redirect()->route('patient.appointments.index')->with('success', 'Appointment booked successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        if ($appointment->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($appointment->status != 'scheduled') {
            return redirect()->route('patient.appointments.index')->with('error', 'Only scheduled appointments can be canceled.');
        }

        $appointment->delete();

        return redirect()->route('patient.appointments.index')->with('success', 'Appointment canceled successfully.');
    }
}
