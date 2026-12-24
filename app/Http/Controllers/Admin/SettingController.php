<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Beispiel: Einstellungen abrufen
        $settings = []; // Ersetzen Sie dies durch die tatsächliche Logik
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Beispiel: Einstellungen aktualisieren
        // Logik zum Speichern der Einstellungen hier hinzufügen
        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully');
    }
}
