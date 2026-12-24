<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;

class AppointmentController extends Controller
{
    public function create(Request $request)
    {
        $date = $request->input('date');
        $doctorId = $request->input('doctor_id');
        $doctor = User::find($doctorId);

        if (!$doctor || $doctor->role != 'doctor') {
            return redirect()->back()->with('error', 'Invalid doctor ID.');
        }

        return view('patient.book-appointment', compact('date', 'doctor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_time' => 'required|date'
        ]);

        Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $request->input('doctor_id'),
            'appointment_time' => $request->input('appointment_time'),
            'status' => 'scheduled',
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Appointment booked successfully.');
    }
}
