<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Enums\Roles;
use Illuminate\Validation\Rules\Enum;

class AuthController extends Controller
{
    public function show()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => "User doesn't exist"
            ]);
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => "password is incorrect"
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('profile.index');


        /* $redirect = redirect()->route('profile.index');*/

        /*if (session()->has('url.intended')) {
            $redirect = redirect()->intended();
        } else {
            $redirect = redirect()->route('profile.index');
        }*/


        /*$role = Roles::from($user->role);
        // Enum::from translate de variable naar enum case

        switch ($role) {
            case Roles::ADMIN:
                return redirect('/profile');
            case Roles::MANAGER:
                return redirect('/profile');
            case Roles::EMPLOYEE:
                return redirect('/profile');
            case Roles::CUSTOMER:
                return redirect('/profile');
        }*/

        /*if ($user->role === Roles::MANAGER) {
            return redirect('/Films');
        }

        if ($user->role === Roles::ADMIN) {
            return redirect('/Films');
        }

        if ($user->role === Roles::CUSTOMER) {
            return redirect('/');
        }*/

        /*        return redirect('/');*/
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
