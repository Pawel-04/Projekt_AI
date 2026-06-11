@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edytuj Wydatek</h1>
        <p class="text-gray-600 mt-2">Wprowadź poprawki do zapisanego dokumentu.</p>
    </div>

    @if ($errors->any())
        <div class="max-w-3xl mx-auto bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg shadow-sm">
            <ul class="list-disc pl-5 text-red-700 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-orange-500">
        <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                <div class="md:col-span-2">
                    <div class="flex justify-between items-end mb-1">
                        <label class="block text-gray-700 text-sm font-bold" for="contractor_id">Sprzedawca
                            (Kontrahent)</label>
                        <a href="{{ route('contractors.create', ['from' => 'expense']) }}"
                            class="text-xs text-orange-600 hover:text-orange-800 font-semibold">+
                            Nowy sprzedawca</a>
                    </div>
                    <select name="contractor_id" id="contractor_id"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-orange-500 bg-white">
                        <option value="">-- Wybierz firmę z listy (Opcjonalnie) --</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ old('contractor_id', $expense->contractor_id) == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="expense_date">Data dokumentu *</label>
                    <input type="date" name="expense_date" id="expense_date"
                        value="{{ old('expense_date', $expense->expense_date) }}" required max="{{ date('Y-m-d') }}"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-orange-500">
                </div>

                <div>
                    <div class="flex justify-between items-end mb-1">
                        <label class="block text-gray-700 text-sm font-bold" for="category_id">Kategoria *</label>
                        <a href="{{ route('categories.create', ['from' => 'expense']) }}" class="text-xs text-orange-600 hover:text-orange-800 font-semibold">+
                            Nowa kategoria</a>
                    </div>
                    <select name="category_id" id="category_id" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-orange-500 bg-white">
                        <option value="">-- Wybierz kategorię --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="document_number">Numer dokumentu
                        *</label>
                    <input type="text" name="document_number" id="document_number"
                        value="{{ old('document_number', $expense->document_number) }}" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-orange-500">
                </div>

                <div class="relative">
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="amount">Kwota brutto *</label>
                    <input type="number" name="amount" id="amount" step="0.01" min="0.01"
                        value="{{ old('amount', $expense->amount) }}" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-orange-500 text-right pr-10">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-500 font-bold"
                        style="top: 28px;">
                        zł
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-1" for="description">Czego dotyczy zakup?
                        (Opis)</label>
                    <textarea name="description" id="description" rows="3"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-orange-500">{{ old('description', $expense->description) }}</textarea>
                </div>

            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('expenses.index') }}"
                    class="text-sm font-bold text-gray-500 hover:text-gray-800 transition">
                    &larr; Anuluj i wróć
                </a>
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded shadow-lg transition">
                    Zapisz zmiany
                </button>
            </div>
        </form>
    </div>
@endsection
