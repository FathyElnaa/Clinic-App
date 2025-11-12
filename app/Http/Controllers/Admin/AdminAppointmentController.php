<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    public function index(){
        $appointments = Appointment::latest()->paginate(8);
        return view('admin.appointment.home',compact('appointments'));
    }
}
