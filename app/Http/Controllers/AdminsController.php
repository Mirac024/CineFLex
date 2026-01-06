<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Enums\Roles;

class AdminsController extends Controller
{

    public function index()
    {
        $admins = User::where('role', 'admin')->get();

        return view('Admins.AdminDashboard', compact('admins'));
    }


    public function create()
    {
        return view('Admins.CreateAdmin');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'email'        => 'required|string|email|max:255|unique:users,email',
            'password'     => 'required|string|confirmed|min:8',
            'first_name'   => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
        ]);

        User::create([
            'first_name'   => $data['first_name'],
            'middle_name'  => $data['middle_name'] ?? null,
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'phone_number' => $data['phone_number'],
            'password'     => Hash::make($data['password']),
            'role'         => Roles::MANAGER
        ]);

        return redirect()->route('admins.index');
    }

    /**
     * Formulier: admin bewerken
     */
    public function edit($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        return view('Admins.EditAdmin', compact('admin'));
    }

    /**
     * Admin updaten
     */
    public function update(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        $data = $request->validate([
            'email'        => 'required|string|email|max:255|unique:users,email,' . $admin->id,
            'first_name'   => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
        ]);

        $admin->update($data);

        return redirect()->route('admins.index');
    }

    /**
     * Admin verwijderen
     */
    public function destroy($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        $admin->delete();

        return redirect()->route('admins.index');
    }
}
