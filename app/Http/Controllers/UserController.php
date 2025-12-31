<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function user_admin()
    {
        if (Auth::check() && Auth::user()->userType == 'user') {
            return view('dashboard');
        } else if (Auth::check() && Auth::user()->userType == 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect('/');
        }
    }

    public function index(){
        $doctors = Doctor::all();
        return view('index',compact('doctors'));
    }

    public function DoctorsAll(){
        $doctors = Doctor::all();
        return view('all_doctors',compact('doctors'));
    }
    public function Appointview(){
        $doctors = Doctor::All();
        return view('appointment',compact('doctors'));
    }


    public function Appoint(Request $request){
    $appoint = new Appointment();
    $appoint->user_id = auth()->id(); // اضافه شد
    $appoint->name = $request->name;
    $appoint->phone = $request->Phone; 
    $appoint->speciality = $request->speciality;
    $appoint->email = $request->Email ;
    $appoint->message = $request->message;
    $appoint->status = 'pending';
    $appoint->save();

    return redirect()->back()->with('appoint_message','Your request submitted successfully');
}
    public function About(){
        return view('about');
    }
        public function Contact(){
        return view('contact');
    }
    public function myAppointments()
{
    $appointments = Appointment::where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('user.my_appointments', compact('appointments'));
}
    public function cancelAppointment($id)
{
    $appointment = Appointment::where('id', $id)
        ->where('user_id', auth()->id()) // مطمئن می‌شویم فقط صاحب اپوینتمنت بتواند حذف کند
        ->firstOrFail();

    $appointment->delete();

    return redirect()->route('my.appointments')->with('success', 'Appointment canceled successfully.');
}


}
