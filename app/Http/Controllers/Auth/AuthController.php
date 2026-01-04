<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use PhpParser\Error;
use function Laravel\Prompts\error;

class AuthController extends Controller
{
    public function forgotPasswordPage()
    {
        return view('auth.forgot-password');
    }


    public function requestReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = User::where('email', $request->email)->value('email');

        if(!$email)
        {
            return back()->withErrors(['this email does not exist']);
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::ResetLinkSent
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function resetPasswordPage($token)
    {
        return view('auth.password-reset', [
            'token' => $token,
            'email' => request('email'),
        ]);
    }

    public function storeNewPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(16)
                ->mixedCase()
                ->numbers()
                ->symbols(),
                /*->uncompromised() dit is bruikbaar voor wachtwoorden die mogelijk al in data breaches vaak gezien worden. dit kan zorgen voor errors dus mischien niet handig voor debuggen   */
            ],
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
        ),
            function ($user, $password) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($password),

                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);

    }


}
