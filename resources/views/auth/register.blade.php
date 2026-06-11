@extends('layouts.guest')

@section('content')
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full border-t-4 border-green-500">

            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Dołącz do nas</h2>
                <p class="text-gray-500 mt-2">Rozpocznij kontrolę nad swoim biznesem</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                    <div class="flex">
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Ups! Znaleźliśmy błędy:</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Imię i Nazwisko</label>
                    <input
                        class="shadow-sm appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500"
                        id="name" type="text" name="name" placeholder="Jan Kowalski" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Adres E-mail</label>
                    <input
                        class="shadow-sm appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500"
                        id="email" type="email" name="email" placeholder="jan@kowalski.pl" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Hasło</label>
                    <input
                        class="shadow-sm appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500"
                        id="password" type="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password_confirmation">Powtórz
                        Hasło</label>
                    <input
                        class="shadow-sm appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-green-500"
                        id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••"
                        required>
                </div>

                <button
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200"
                    type="submit">
                    Załóż konto
                </button>
            </form>

            <p class="text-center text-gray-600 mt-6 text-sm">
                Masz już konto? <a href="{{ route('login') }}" class="text-green-600 font-bold hover:text-green-800">Zaloguj
                    się</a>
            </p>

        </div>
    </div>
@endsection
