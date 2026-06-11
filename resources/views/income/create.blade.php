@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dodaj Nowy Przychód</h1>
        <p class="text-gray-600 mt-2">Wypełnij dane dokumentu i dodaj pozycje (usługi/towary).</p>
    </div>

    @if ($errors->any())
        <div class="max-w-4xl mx-auto bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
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

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-green-500">
        <form action="{{ route('incomes.store') }}" method="POST" id="income-form">
            @csrf <h2 class="text-lg font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Dane ogólne</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                <div class="md:col-span-2">
                    <div class="flex justify-between items-end mb-2">
                        <label class="block text-gray-700 text-sm font-bold" for="contractor_id">Kontrahent (Klient)
                            *</label>
                        <a href="{{ route('contractors.create', ['from' => 'income']) }}"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">+
                            Dodaj nowego</a>
                    </div>
                    <select name="contractor_id" id="contractor_id"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 bg-white">
                        <option value="">-- Osoba fizyczna (Brak / Paragon) --</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ old('contractor_id') == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Data Sprzedaży *</label>
                    <input type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" required
                        max="{{ date('Y-m-d') }}"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <div class="flex justify-between items-end mb-2">
                        <label class="block text-gray-700 text-sm font-bold" for="category_id">Kategoria *</label>
                        <a href="{{ route('categories.create', ['from' => 'income']) }}"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">+ Dodaj nową</a>
                    </div> <select name="category_id" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 bg-white">
                        <option value="">-- Wybierz --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Numer dokumentu (Faktury) *</label>
                    <input type="text" name="document_number" value="{{ old('document_number') }}"
                        placeholder="np. FV 1/2026" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Opis / Uwagi dodatkowe</label>
                    <textarea name="description" rows="2" placeholder="Opcjonalny opis"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="flex justify-between items-end border-b border-gray-200 pb-2 mb-4">
                <h2 class="text-lg font-bold text-gray-800">Pozycje na dokumencie</h2>
                <button type="button" id="add-item-btn"
                    class="text-sm bg-green-100 text-green-700 hover:bg-green-200 font-bold py-1 px-3 rounded transition flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Dodaj kolejną pozycję
                </button>
            </div>

            <div id="items-container" class="space-y-4 mb-8">
                <div
                    class="item-row flex flex-col md:flex-row gap-4 items-end bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="flex-1 w-full">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Nazwa usługi /
                            towaru *</label>
                        <input type="text" name="items[0][name]" placeholder="np. Tworzenie grafiki" required
                            class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="w-full md:w-24">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Ilość *</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" required
                            class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 text-center">
                    </div>

                    <div class="w-full md:w-32">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-1">Cena jedn. (zł)
                            *</label>
                        <input type="number" name="items[0][unit_price]" step="0.01" placeholder="0.00" min="0.01"
                            required
                            class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 text-right">
                    </div>

                    <div class="w-full md:w-auto pt-4 md:pt-0">
                        <button type="button"
                            class="remove-item-btn hidden w-full md:w-auto bg-red-100 hover:bg-red-200 text-red-600 font-bold py-2 px-3 rounded transition">
                            Usuń
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center pt-6 border-t border-gray-200 gap-4">
                <a href="{{ route('incomes.index') }}"
                    class="text-sm font-bold text-gray-500 hover:text-gray-800 transition">
                    &larr; Anuluj i wróć
                </a>

                <button type="submit"
                    class="w-full md:w-auto bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded shadow-lg transition">
                    Zapisz dokument
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const addButton = document.getElementById('add-item-btn');
            let itemIndex = 0;

            addButton.addEventListener('click', function() {
                itemIndex++;

                const firstRow = container.querySelector('.item-row');
                const newRow = firstRow.cloneNode(true);

                const inputs = newRow.querySelectorAll('input');
                inputs.forEach(input => {
                    input.value = '';

                    const oldName = input.getAttribute('name');
                    const newName = oldName.replace(/\[\d+\]/, `[${itemIndex}]`);
                    input.setAttribute('name', newName);

                    if (input.getAttribute('type') === 'number' && !input.getAttribute('step')) {
                        input.value = 1;
                    }
                });

                const removeBtn = newRow.querySelector('.remove-item-btn');
                removeBtn.classList.remove('hidden');

                removeBtn.addEventListener('click', function() {
                    newRow.remove();
                });

                container.appendChild(newRow);
            });
        });
    </script>
@endsection
