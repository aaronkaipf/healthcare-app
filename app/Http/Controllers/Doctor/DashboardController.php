<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Termine des angemeldeten Arztes abrufen
        $appointments = Appointment::where('doctor_id', Auth::id())->with('patient')->get();

        // Termine an die View übergeben
        return view('doctor.test', ['appointments' => $appointments]);
    }
}
