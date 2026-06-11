<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    // 1. Wyświetla formularz podawania e-maila
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Generuje token i "wysyła" e-mail (do pliku log)
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $token = Str::random(64);

        // Zapis do systemowej tabeli tokenów
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        // Wysyłka wiadomości e-mail
        Mail::raw("Witaj!\n\nOto Twój link do resetu hasła:\n" . url('/reset-hasla/' . $token) . "\n\nZignoruj tę wiadomość, jeśli to nie Ty prosiłeś o zmianę.", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Resetowanie hasła w systemie');
        });

        return back()->with('success', 'Link do resetu hasła został pomyślnie wysłany na Twoją skrzynkę e-mail!');
    }

    // 3. Wyświetla formularz wpisywania nowego hasła
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // 4. Waliduje token i zmienia hasło w bazie
    public function reset(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
            'token'    => 'required'
        ]);

        $resetRecord = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        // Weryfikacja poprawności tokenu
        if (!$resetRecord || $resetRecord->token !== $request->token) {
            return back()->withErrors(['email' => 'Nieprawidłowy lub nieaktualny token resetowania.']);
        }

        // Zmiana hasła dla użytkownika
        $user = User::where('email', $request->email)->first();
        $user->password_hash = Hash::make($request->password);
        $user->save();

        // Usunięcie zużytego tokenu
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/logowanie')->with('success', 'Hasło zostało pomyślnie zmienione! Możesz się teraz zalogować.');
    }
}
