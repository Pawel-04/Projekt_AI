@extends('layouts.public')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="text-center">
            <h1 class="text-9xl font-extrabold text-red-500">403</h1>
            <h2 class="text-3xl font-bold text-gray-900 mt-4">Brak dostępu</h2>
            <p class="text-gray-500 mt-4 mb-8">
                Nie masz uprawnień do wyświetlenia tej strony.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('welcome') }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition">
                    Wróć na stronę główną
                </a>
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg transition">
                        Przejdź do pulpitu
                    </a>
                @endauth
            </div>
        </div>
    </div>
@endsection
