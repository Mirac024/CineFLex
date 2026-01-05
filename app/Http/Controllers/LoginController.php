<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('login');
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


        if ($user->role === 'admin') {
            return redirect('/admin');
        }

        if ($user->role === 'user') {
            return redirect('/dashboard');
        }

        return redirect('/');
    }
}
