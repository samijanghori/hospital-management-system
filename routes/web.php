<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', [UserController::class,'index'])->name('index');
Route::get('all_doctors', [UserController::class,'DoctorsAll'])->name('all_doctors');
Route::get('appointment',[UserController::class,'Appointview'])->name('appointment.form');
Route::post('appointment', [UserController::class,'Appoint'])->name('appointment');
Route::get('about',[UserController::class,'About'])->name('about');
Route::get('contact',[UserController::class,'Contact'])->name('contact');


Route::get('/dashboard', [UserController::class,'user_admin'])->middleware(['auth','verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Admin Dashboard
    Route::get('admin/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');

    //user
     Route::get('/my-appointments', [UserController::class,'myAppointments'])
        ->name('my.appointments');


        Route::delete('appointments/{id}/cancel', [UserController::class, 'cancelAppointment'])->name('appointments.cancel');

    // Doctor
    Route::get('add_doctor',[AdminController::class,'AddDoctor'])->name('add_doctor');
    Route::post('post_add_doctor',[AdminController::class,'PostAddDoctor'])->name('post_add_doctor');
    Route::get('view_doctor',[AdminController::class,'ViewDoctor'])->name('view_doctor');
    Route::get('delete_doctor/{id}',[AdminController::class,'DeleteDoctor'])->name('delete_doctor');
    Route::get('update_doctor/{id}',[AdminController::class,'UpdateDoctor'])->name('update_doctor');
    Route::put('doctor_update_put/{id}',[AdminController::class,'DoctorUpdatePut'])->name('doctor_update_put');

    // Appointment
    Route::get('view_appointment',[AdminController::class,'viewAppointments'])->name('view_appointments');
    Route::post('update_status/{id}',[AdminController::class,'updateStatus'])->name('update_status');
});

require __DIR__.'/auth.php';
