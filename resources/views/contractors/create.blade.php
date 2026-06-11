@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dodaj Nowego Kontrahenta</h1>
        <p class="text-gray-600 mt-2">Wypełnij formularz, aby dodać klienta do bazy.</p>
    </div>

    @if (session('success'))
        <div class="max-w-4xl mx-auto bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg shadow-sm">
            <p class="text-green-700 font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="max-w-4xl mx-auto bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
            <ul class="list-disc pl-5 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-blue-500">
        <form action="{{ route('contractors.store') }}" method="POST">
            @csrf

            <input type="hidden" name="from" value="{{ request('from') }}">
            <h2 class="text-lg font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Dane firmy / osoby</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Pełna nazwa lub Imię i Nazwisko *</label>
                    <input type="text" name="full_name" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">NIP (opcjonalnie)</label>
                    <input type="text" name="tax_id"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Telefon (opcjonalnie)</label>
                    <input type="text" name="phone"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Adres E-mail (opcjonalnie)</label>
                    <input type="email" name="email"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <h2 class="text-lg font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6 mt-8">Adres</h2>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Adres siedziby / zamieszkania *</label>
                <input type="text" name="address" required placeholder="np. ul. Główna 10, 00-001 Warszawa"
                    value="{{ old('address') }}"
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-200 mt-8">
                @php
                    $backUrl = route('contractors.index');
                    if (request('from') === 'income') {
                        $backUrl = route('incomes.create');
                    }
                    if (request('from') === 'expense') {
                        $backUrl = route('expenses.create');
                    }
                @endphp

                <a href="{{ $backUrl }}" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition">
                    &larr; Wróć
                </a>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded shadow-lg transition">
                    Zapisz kontrahenta
                </button>
            </div>
        </form>
    </div>
@endsection
