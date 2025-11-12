<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Major;

class PatientController extends Controller
{
    public function home()
    {
        $majors = Major::take(4)->get();
        $doctors = Doctor::take(7)->get();
        return view('clinic.index', compact('majors', 'doctors'));
    }

    public function majors()
    {
        $majors = Major::paginate(12);
        return view('clinic.majors', compact('majors'));
    }
    public function doctorsByMajor(Major $major)
    {
        $doctors = $major->doctors()->paginate(8);
        // $doctors = Doctor::where('major_id', $id)->paginate(8);
        return view('clinic.doctorsByMajor', compact('major', 'doctors'));
    }

    public function allDoctors()
    {
        $doctors = Doctor::paginate(8);
        return view('clinic.allDoctors', compact('doctors'));
    }
}
