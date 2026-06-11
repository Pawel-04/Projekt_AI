@extends('layouts.guest')

@section('content')
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md mx-auto mt-10">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Resetowanie hasła</h2>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Adres e-mail przypisany do konta:</label>
                <input type="email" name="email" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit"
                class="w-full bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700 transition duration-150">
                Wyślij link resetujący
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            <a href="/logowanie" class="text-indigo-600 hover:text-indigo-800 hover:underline transition">Wróć do
                logowania</a>
        </p>
    </div>
@endsection
