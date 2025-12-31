<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Appointment;

class AdminController extends Controller
{
    // DASHBOARD
    public function dashboard()
    {
        $totalDoctors = Doctor::count();
        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $acceptedAppointments = Appointment::where('status', 'accept')->count();

        $latestAppointments = Appointment::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalDoctors',
            'totalAppointments',
            'pendingAppointments',
            'acceptedAppointments',
            'latestAppointments'
        ));
    }

    // DOCTOR MANAGEMENT
    public function AddDoctor() { return view('admin.add_doctor'); }

    public function PostAddDoctor(Request $request)
    {
        $object = new Doctor();
        $object->doctor_name = $request->doctor_name;
        $object->doctor_phone = $request->doctor_phone;
        $object->specialty = $request->specialty;
        $object->room_number = $request->room_number;

        if ($request->hasFile('doctor_image')) {
            $image = $request->doctor_image;
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $image->move('proj_img', $image_name);
            $object->doctor_image = $image_name;
        }

        $object->save();

        return redirect()->back()->with('doctor_added','Doctor Added Successfully');
    }

    public function ViewDoctor()
    {
        $doctor = Doctor::all();
        return view('admin.view_doctor', compact('doctor'));
    }

    public function DeleteDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->back()->with('doctor_deleted','Doctor Deleted Successfully');
    }

    public function UpdateDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.update_doctor', compact('doctor'));
    }

    public function DoctorUpdatePut(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $doctor->doctor_name = $request->doctor_name;
        $doctor->doctor_phone = $request->doctor_phone;
        $doctor->specialty = $request->specialty;
        $doctor->room_number = $request->room_number;

        if ($request->hasFile('doctor_image')) {
            $image = $request->doctor_image;
            $image_name = time() . '.' . $image->getClientOriginalExtension();
            $image->move('proj_img', $image_name);
            $doctor->doctor_image = $image_name;
        }

        $doctor->save();

        return redirect()->route('view_doctor')->with('doctor_updated','Doctor Updated Successfully');
    }

    // APPOINTMENTS MANAGEMENT
    public function viewAppointments()
    {
        $appoint = Appointment::all();
        return view('admin.view_appointment', compact('appoint'));
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return redirect()->back()->with('status_updated','Appointment Status Updated');
    }
}
