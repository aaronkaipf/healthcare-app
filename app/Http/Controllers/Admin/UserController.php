<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Listet alle Benutzer
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // Zeigt das Formular zum Erstellen neuer Benutzer
    public function create()
    {
        return view('admin.users.create');
    }

    // Speichert einen neuen Benutzer
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8'
        ]);

        $validatedData['password'] = Hash::make($request->password);

        User::create($validatedData);
        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    // Zeigt das Formular zum Bearbeiten eines Benutzers
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Aktualisiert einen Benutzer
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validatedData);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    // Löscht einen Benutzer
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }
}
