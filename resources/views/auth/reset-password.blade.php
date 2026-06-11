@extends('layouts.guest')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md mx-auto mt-10">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Ustaw nowe hasło</h2>

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Adres e-mail:</label>
                <input type="email" name="email" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nowe hasło:</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Powtórz nowe hasło:</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700 transition duration-150">
                Zapisz nowe hasło
            </button>
        </form>
    </div>
@endsection
