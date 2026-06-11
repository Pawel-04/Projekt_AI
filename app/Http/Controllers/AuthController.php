<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Wyświetla formularz logowania
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Przetwarza dane z logowania
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->intended('/pulpit')->with('success', 'Zalogowano pomyślnie!');
        }

        return back()->withErrors([
            'email' => 'Błędny e-mail lub hasło.',
        ])->onlyInput('email');
    }

    // 3. Wyświetla formularz rejestracji
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. Przetwarza dane z rejestracji i tworzy usera
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Jawne przypisanie roli 'user' — rola NIE przechodzi przez $fillable,
        // co eliminuje ryzyko Mass Assignment (podmiana role=admin przez POST).
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
        ]);
        $user->role = 'user';
        $user->save();

        Auth::login($user); // Automatycznie zaloguj po rejestracji

        return redirect('/pulpit')->with('success', 'Konto zostało założone!');
    }

    // 5. Wylogowanie
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Wylogowano pomyślnie.');
    }
}
