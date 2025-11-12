<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Major;
use App\Models\Doctor;
use App\Models\Appointment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        if (! Auth::user()->role == 'admin') {
            abort(403, 'Unauthorized');
        }
        $totalMajor = Major::count();
        $totalDoctor = User::where('role', '!=', 'admin')->where('role', '!=', 'patient')->count(); // --- IGNORE ---//
        $totalPatient = User::where('role', '!=', 'admin')->where('role', '!=', 'doctor')->count(); // --- IGNORE ---//
        $totalAppointment = Appointment::count();
        $recentAppointments = Appointment::with(['doctor', 'patient'])->latest()->paginate(5);
        $topDoctors = Doctor::with('major')->withCount('appointments')
            ->orderByDesc('appointments_count')
            ->take(5)
            ->get();

        return view('admin.home', ['totalMajor' => $totalMajor, 'totalPatient' => $totalPatient,
            'totalDoctor' => $totalDoctor, 'totalAppointment' => $totalAppointment, 'recentAppointments' => $recentAppointments, 'topDoctors' => $topDoctors]);
    }
}
