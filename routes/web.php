<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdminMiddleware;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\IsDoctorMiddleware;
use App\Http\Middleware\IsPaientMiddleware;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Doctor\DoctorsController;
use App\Http\Controllers\Patient\PatientController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Doctor\DoctorAppointmentController;
use App\Http\Controllers\Doctor\InformationDoctor;
use App\Http\Controllers\Patient\PatientAppointmentController;
use App\Models\Doctor;
use App\Models\Major;


Route::get('/', function () {
    $majors = Major::take(4)->get();
    $doctors = Doctor::take(7)->get();
    return view('clinic.index',compact('majors', 'doctors'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//lang
Route::get('/ar',function(){
    session()->put('locale','ar');
    return redirect()->back();
})->name('Ar');
Route::get('/en',function(){
    session()->put('locale','en');
    return redirect()->back();
})->name('En');

//admin
Route::middleware(['auth', 'verified',IsAdminMiddleware::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('/majors', MajorController::class);
    Route::resource('/doctors', DoctorController::class);
    Route::get('/appointments',[AdminAppointmentController::class,'index'])->name('admin.appointments');

});

//clinic patient
Route::prefix('patient')->group(function () {
    Route::get('/home', [PatientController::class, 'home'])->name('patient.home');
    Route::get('/majors', [PatientController::class, 'majors'])->name('patient.majors');
    Route::get('/doctors/{major}', [PatientController::class, 'doctorsByMajor'])->name('patient.doctorsByMajor');
    Route::get('/doctors', [PatientController::class, 'allDoctors'])->name('patient.allDoctors');

    //Appointments
    Route::get('/appointments', [PatientAppointmentController::class, 'index'])->name('patient.appointments.index')->middleware(['auth', 'verified',IsPaientMiddleware::class]);
    Route::get('/appointments/create/{doctor}', [PatientAppointmentController::class, 'create'])->name('patient.appointments.create')->middleware(['auth', 'verified',IsPaientMiddleware::class]);
    Route::post('/appointments/store/{doctor}', [PatientAppointmentController::class, 'store'])->name('patient.appointments.store')->middleware(['auth', 'verified',IsPaientMiddleware::class]);
    Route::delete('/appointments/destroy/{appointment}', [PatientAppointmentController::class, 'destroy'])->name('patient.appointments.destroy')->middleware(['auth', 'verified',IsPaientMiddleware::class]);
});

//doctor

Route::middleware(['auth', 'verified',IsDoctorMiddleware::class])->prefix('doctor')->group(function (){
    Route::get('/home',[DoctorsController::class, 'index'])->name('doctor.index');
    Route::get('/appointments',[DoctorAppointmentController::class, 'index'])->name('doctor.appointments');
    Route::post('/appointments/complete/{appointment}',[DoctorAppointmentController::class, 'complete'])->name('doctor.appointments.complete');
    Route::post('/appointments/cancel/{appointment}',[DoctorAppointmentController::class, 'cancel'])->name('doctor.appointments.cancel');
    Route::get('/information/{doctor}',[InformationDoctor::class,'show'])->name('doctor.information.show');
    Route::get('/information/{doctor}/edit',[InformationDoctor::class,'edit'])->name('doctor.information.edit');
    Route::put('/information/{doctor}/edit',[InformationDoctor::class,'update'])->name('doctor.information.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
