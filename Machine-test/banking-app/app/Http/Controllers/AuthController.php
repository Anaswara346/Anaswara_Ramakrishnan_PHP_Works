<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc|regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/|unique:users,email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        do {
            $account_number = (string) random_int(100000000000, 999999999999);
        }while(User::where('account_number', $account_number)->exists());

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'account_number' => $account_number
        ]);

        return redirect()->route('login')
                ->with('success', 'Account registered successfully. Please login.');

    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->intended('/index');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match',
        ])
        ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')
                        ->with('success', 'You have logout successfully');
    }
}
