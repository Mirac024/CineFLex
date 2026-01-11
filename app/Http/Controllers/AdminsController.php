<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;


class AdminsController extends Controller
{

    public function index()
    {
        $admins = User::where('role', 'admin')->get();

        return view('Admins.AdminDashboard', compact('admins'));
    }


    public function create()
    {
        $theaters = \App\Models\Theater::all();

        return view('Admins.CreateAdmin', compact('theaters'));
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'email'        => 'required|email|unique:users,email',
            'first_name'   => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'theater_id'   => 'required|exists:theaters,id',
        ]);


        $admin = User::create([
            'first_name'   => $data['first_name'],
            'middle_name'  => $data['middle_name'],
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'phone_number' => $data['phone_number'],
            'theater_id'   => $data['theater_id'],
            'role'         => 'admin',
        ]);
        Password::sendResetLink([
            'email' => $admin->email
        ]);

        return redirect()->route('admins.index');

    }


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
