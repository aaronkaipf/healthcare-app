<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // Beispiel: Daten für Berichte abrufen
        $reports = []; // Ersetzen Sie dies durch die tatsächliche Logik
        return view('admin.reports.index', compact('reports'));
    }
}
