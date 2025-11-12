<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InformationDoctor extends Controller
{
    public function show(Doctor $doctor)
    {
        if (Auth::user()->doctor != $doctor) {
            abort(403, 'Unauthorized action.');
        }

        return view('doctor.informationDoctor.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $majors = Major::all();

        return view('doctor.informationDoctor.edit', compact('doctor', 'majors'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        if (Auth::user()->doctor != $doctor) {
            abort(403, 'Unauthorized action.');
        }
        $request->validate([
            'name' => 'required|string|max:255',
            'major_id' => 'required',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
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

        return redirect()->route('doctor.information.show',$doctor)->with('success', 'Doctor updated successfully.');
    }
}
