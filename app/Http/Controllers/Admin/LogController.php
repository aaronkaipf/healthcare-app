<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index()
    {
        // Beispiel: Logs abrufen
        $logs = []; // Ersetzen Sie dies durch die tatsächliche Logik
        return view('admin.logs.index', compact('logs'));
    }
}
