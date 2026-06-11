@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mb-6">
        <a href="{{ route('contractors.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition">
            &larr; Wróć do bazy kontrahentów
        </a>
    </div>

    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-indigo-500">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $contractor->full_name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Karta klienta dodana w systemie:
                    {{ $contractor->created_at->format('d.m.Y') }}</p>
            </div>
            <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                Aktywny
            </span>
        </div>

        <div class="p-6">
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wide border-b border-gray-100 pb-2 mb-4">Dane
                firmowe i kontaktowe</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase font-bold mb-1">Numer NIP</p>
                    <p class="text-gray-900 font-medium">{{ $contractor->tax_id ?? 'Brak podanego numeru NIP' }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase font-bold mb-1">Adres</p>
                    <p class="text-gray-900 font-medium">{{ $contractor->address ?? 'Brak podanego adresu' }}</p>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase font-bold mb-1">Adres E-mail</p>
                    <p class="text-gray-900 font-medium">
                        @if ($contractor->email)
                            <a href="mailto:{{ $contractor->email }}"
                                class="text-indigo-600 hover:underline">{{ $contractor->email }}</a>
                        @else
                            Brak adresu e-mail
                        @endif
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-xs text-gray-500 uppercase font-bold mb-1">Telefon kontaktowy</p>
                    <p class="text-gray-900 font-medium">{{ $contractor->phone ?? 'Brak numeru telefonu' }}</p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <a href="{{ route('contractors.edit', $contractor->id) }}"
                class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 font-bold py-2 px-5 rounded shadow-sm transition">
                Edytuj dane
            </a>
            <form action="{{ route('contractors.destroy', $contractor->id) }}" method="POST" class="m-0 p-0">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Czy na pewno usunąć tego kontrahenta?')"
                    class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 font-bold py-2 px-5 rounded shadow-sm transition">
                    Usuń klienta
                </button>
            </form>
        </div>
    </div>
@endsection
