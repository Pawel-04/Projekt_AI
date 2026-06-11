@extends('layouts.guest')

@section('content')
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full border-t-4 border-indigo-600">

            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Witaj z powrotem</h2>
                <p class="text-gray-500 mt-2">Zaloguj się do swojego asystenta biznesu</p>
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

            <form action="{{ route('login') }}" method="POST">
                @csrf <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Adres E-mail</label>
                    <input
                        class="shadow-sm appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        id="email" type="email" name="email" placeholder="jan@kowalski.pl" required>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between mb-2">
                        <label class="block text-gray-700 text-sm font-bold" for="password">Hasło</label>
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">Zapomniałeś
                            hasła?</a>
                    </div>
                    <input
                        class="shadow-sm appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        id="password" type="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="flex items-center mb-6">
                    <input id="remember" type="checkbox" name="remember"
                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="remember" class="ml-2 text-sm text-gray-700">Zapamiętaj mnie</label>
                </div>

                <button
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition duration-200"
                    type="submit">
                    Zaloguj się
                </button>
            </form>

            <p class="text-center text-gray-600 mt-6 text-sm">
                Nie masz jeszcze konta? <a href="{{ route('register') }}"
                    class="text-indigo-600 font-bold hover:text-indigo-800">Zarejestruj się</a>
            </p>

        </div>
    </div>
@endsection
