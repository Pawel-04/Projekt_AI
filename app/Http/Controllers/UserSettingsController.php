<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserSettingsController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('user.settings', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'required|string|max:500',
        ]);

        // Aktualizacja rekordu w bazie
        $user->update([
            'name'    => $request->name,
            'address' => $request->address,
        ]);

        return redirect()->route('settings.edit')->with('success', 'Twoje dane zostały pomyślnie zaktualizowane!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Używamy NAZWY KOLUMNY, która faktycznie istnieje w bazie!
        $user->password_hash = Hash::make($request->password);
        $user->save();

        return redirect()->route('settings.edit')->with('success', 'Hasło zostało pomyślnie zmienione!');
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required'         => 'Musisz podać hasło aby potwierdzić usunięcie konta.',
            'password.current_password' => 'Podane hasło jest nieprawidłowe.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Wylogowanie przed usunięciem
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Usunięcie konta — cascade w bazie usuwa wszystkie powiązane dane
        $user->delete();

        return redirect()->route('welcome')
            ->with('success', 'Twoje konto zostało trwale usunięte. Dziękujemy za korzystanie z serwisu.');
    }
}
