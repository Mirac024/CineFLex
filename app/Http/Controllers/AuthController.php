<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function index()
    {
        return view('Auth.loginPage');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }
        return back()->withErrors([
            'email' => 'De ingevoerde gegevens zijn niet correct.',
        ])->onlyInput('email');
    }


    public function showRegistrationForm()
    {
        return view('Auth.registrationPage');
    }


    public function registratie(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|confirmed|min:8',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
        ]);

        $user = User::create([
            'first_name'   => $data['first_name'],
            'middle_name'  => $data['middle_name'] ?? null,
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'phone_number' => $data['phone_number'],
            'password'     => Hash::make($data['password']),
            'role'         => 'user',
        ]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home');
//        return redirect()->route('login')->with('success', 'Account succesvol aangemaakt!');
    }
}
