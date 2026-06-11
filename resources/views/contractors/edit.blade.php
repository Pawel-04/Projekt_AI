@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edytuj Kontrahenta</h1>
        <p class="text-gray-600 mt-2">Zaktualizuj dane klienta lub firmy w swojej bazie.</p>
    </div>

    @if ($errors->any())
        <div class="max-w-3xl mx-auto bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
            <ul class="list-disc pl-5 text-red-700 text-sm font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-indigo-500">
        <form action="{{ route('contractors.update', $contractor->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="full_name">Pełna nazwa firmy lub Imię i
                        Nazwisko *</label>
                    <input type="text" name="full_name" id="full_name"
                        value="{{ old('full_name', $contractor->full_name) }}" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="tax_id">Numer NIP (Opcjonalnie)</label>
                    <input type="text" name="tax_id" id="tax_id" value="{{ old('tax_id', $contractor->tax_id) }}"
                        placeholder="np. 1234567890"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Telefon kontaktowy</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $contractor->phone) }}"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Adres E-mail</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $contractor->email) }}"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="address">Adres siedziby /
                        zamieszkania</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $contractor->address) }}"
                        placeholder="ul. Przykładowa 1, 00-000 Miasto"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('contractors.index') }}"
                    class="text-sm font-bold text-gray-500 hover:text-gray-800 transition">
                    &larr; Anuluj i wróć
                </a>
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded shadow-lg transition">
                    Zapisz zmiany
                </button>
            </div>
        </form>
    </div>
@endsection
