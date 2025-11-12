<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Major;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor::paginate(10);
        return view('admin.doctor.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $majors = Major::all();
        return view('admin.doctor.create', compact('majors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'major_id' => 'required',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'phone' => 'nullable|string|max:15',
            'available_days' => 'nullable|array',
            'available_times' => 'nullable|array',
        ]);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('doctors', 'public');
        } else {
            $imagePath = null;
        }
        // Create User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
        ]);

        // Create Doctor
        Doctor::create([
            'name' => $request->name,
            'user_id' => $user->id,
            'major_id' => $request->major_id,
            'bio' => $request->bio,
            'image' => $imagePath,
            'phone' => $request->phone,
            'available_days' => json_encode($request->available_days),
            'available_times' => json_encode($request->available_times),
        ]);
        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        return view('admin.doctor.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor)
    {
        $majors = Major::all();
        return view('admin.doctor.edit', compact('doctor', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'major_id' => 'required',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'phone' => 'nullable|string|max:15',
            'available_days' => 'nullable|array',
            'available_times' => 'nullable|array',
        ]);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('doctors', 'public');
        } else {
            $imagePath = $doctor->image;
        }

        // Update Doctor
        $doctor->update([
            'name' => $request->name,
            'major_id' => $request->major_id,
            'bio' => $request->bio,
            'image' => $imagePath,
            'phone' => $request->phone,
            'available_days' => json_encode($request->available_days),
            'available_times' => json_encode($request->available_times),
        ]);
        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        if($doctor->image){
            Storage::disk('public')->delete($doctor->image);
        }
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
