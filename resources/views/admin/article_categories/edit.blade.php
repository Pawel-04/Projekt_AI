@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.article-categories.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800">
            &larr; Wróć do listy kategorii
        </a>
    </div>

    <div class="max-w-xl mx-auto bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-yellow-400">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Edytuj kategorię</h2>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 mx-6 mt-4 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.article-categories.update', $articleCategory) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nazwa kategorii <span
                        class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $articleCategory->name) }}" required
                    maxlength="100"
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-yellow-400">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Opis (opcjonalnie)</label>
                <input type="text" name="description" value="{{ old('description', $articleCategory->description) }}"
                    maxlength="255"
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-yellow-400">
            </div>
            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-6 rounded shadow">
                    Zapisz zmiany
                </button>
            </div>
        </form>
    </div>
@endsection
