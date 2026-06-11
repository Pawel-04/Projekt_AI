@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Szczegóły kosztu</h1>
            <a href="{{ route('expenses.index') }}" class="text-indigo-600 hover:underline text-sm">← Wróć do listy</a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-red-500">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Numer dokumentu</p>
                    <p class="text-lg font-bold text-gray-800">{{ $expense->document_number }}</p>
                </div>
                <span class="text-2xl font-bold text-red-600">
                    {{ number_format($expense->amount, 2, ',', ' ') }} zł
                </span>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Data wydatku</p>
                    <p class="text-gray-800 font-medium">
                        {{ \Carbon\Carbon::parse($expense->expense_date)->format('d.m.Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Kategoria</p>
                    <p class="text-gray-800 font-medium">
                        {{ $expense->category?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Kontrahent / Dostawca</p>
                    <p class="text-gray-800 font-medium">
                        {{ $expense->contractor?->full_name ?? 'Osoba fizyczna / Paragon' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Kwota</p>
                    <p class="text-red-600 font-bold text-lg">
                        {{ number_format($expense->amount, 2, ',', ' ') }} zł
                    </p>
                </div>

                @if ($expense->description)
                    <div class="md:col-span-2">
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Opis / Uwagi</p>
                        <p class="text-gray-700">{{ $expense->description }}</p>
                    </div>
                @endif

                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Data dodania</p>
                    <p class="text-gray-500 text-sm">{{ $expense->created_at->format('d.m.Y H:i') }}</p>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-between">
                <a href="{{ route('expenses.edit', $expense) }}"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                    Edytuj
                </a>
                <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                    onsubmit="return confirm('Czy na pewno chcesz usunąć ten wydatek?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                        Usuń
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
