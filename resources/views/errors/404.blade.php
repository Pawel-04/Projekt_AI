@extends('layouts.public')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="text-center">
            <h1 class="text-9xl font-extrabold text-indigo-600">404</h1>
            <h2 class="text-3xl font-bold text-gray-900 mt-4">Strona nie istnieje</h2>
            <p class="text-gray-500 mt-4 mb-8">
                Strona, której szukasz, mogła zostać usunięta lub nigdy nie istniała.
            </p>
            <a href="{{ route('welcome') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition">
                Wróć na stronę główną
            </a>
        </div>
    </div>
@endsection
