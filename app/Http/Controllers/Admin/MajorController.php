<?php

namespace App\Http\Controllers\Admin;

use App\Models\Major;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class MajorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(!Auth::user()->role=='admin'){
            abort(403, 'Unauthorized');
        }
        $majors=Major::paginate(10);
        return view('admin.Major.index', ['majors'=>$majors]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Major.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
        ]);

        Major::create([
            'name'=>$request->name,
        ]);

        return redirect()->route('majors.index')->with('success', 'Major created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Major $major)
    {
        return view('admin.Major.show', ['major'=>$major]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Major $major)
    {
        return view('admin.Major.edit', ['major'=>$major]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Major $major)
    {
        $request->validate([
            'name'=>'required|string|max:255',
        ]);

        $major->update([
            'name'=>$request->name,
        ]);

        return redirect()->route('majors.index')->with('success', 'Major updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Major $major)
    {
        $major->delete();
        return redirect()->route('majors.index')->with('success', 'Major deleted successfully.');
    }
}
