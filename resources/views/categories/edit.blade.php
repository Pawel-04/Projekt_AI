@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-indigo-500">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edytuj kategorię</h2>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nazwa kategorii</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Typ</label>
                <select name="type" required
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                    <option value="income" {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>Przychód
                    </option>
                    <option value="expense" {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>Koszt
                    </option>
                </select>
            </div>

            <div class="flex justify-between items-center border-t border-gray-200 pt-6">
                <a href="{{ route('categories.index') }}"
                    class="text-gray-500 hover:text-gray-800 font-bold text-sm transition">
                    &larr; Anuluj
                </a>
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded shadow transition">
                    Zapisz zmiany
                </button>
            </div>
        </form>
    </div>
@endsection
