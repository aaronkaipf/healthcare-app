<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('patient_id', Auth::id())->with('doctor')->get();
        return view('patient.dashboard', compact('appointments'));
    }
}
