<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Enums\Roles;

class AuthController extends Controller
{

    public function show()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        $user = User::where('email', $email)->first();


        if (!$user) {
            return back()->withErrors([
                'email' => 'User bestaat niet'
            ]);
        }


        if (!Hash::check($password, $user->password)) {
            return back()->withErrors([
                'email' => 'Wachtwoord is fout'
            ]);
        }


        session(['user_id' => $user->id]);


        if ($user->role === Roles::MANAGER) {
            return redirect('/Films');
        }

        if ($user->role === Roles::ADMIN) {
            return redirect('/Films');
        }

        if ($user->role === Roles::CUSTOMER) {
            return redirect('/');
        }

        return redirect('/');
    }


    public function showRegistrationForm()
    {
        return view('Auth.registrationPage');
    }


    public function registratie(Request $request)
    {
        $data = $request->validate([
            'email'        => 'required|string|email|max:255|unique:users,email',
            'password'     => 'required|string|confirmed|min:8',
            'first_name'   => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'    => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
        ]);

        $user = User::create([
            'first_name'   => $data['first_name'],
            'middle_name'  => $data['middle_name'] ?? null,
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'phone_number' => $data['phone_number'],
            'password'     => Hash::make($data['password']),
            'role'         => Roles::CUSTOMER
        ]);
//        Auth::login($user);
//        $request->session()->regenerate();
        return redirect('/login');
//        return redirect()->route('login')->with('success', 'Account succesvol aangemaakt!');
    }
}
