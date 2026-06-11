@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kategorie artykułów</h1>
            <p class="text-gray-600 mt-2">Zarządzaj kategoriami używanymi do klasyfikacji artykułów CMS.</p>
        </div>
        <a href="{{ route('admin.article-categories.create') }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded shadow">
            + Dodaj kategorię
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">{{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-yellow-400 mb-6">
        <form method="GET" class="p-4 flex gap-4 items-end border-b border-gray-200">
            <div class="flex-1">
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Szukaj po nazwie</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="np. Finanse"
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-yellow-400 text-sm">
            </div>
            <button type="submit"
                class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded text-sm">Szukaj</button>
            @if (request('search'))
                <a href="{{ route('admin.article-categories.index') }}"
                    class="text-sm text-gray-500 hover:text-gray-700 py-2">Wyczyść</a>
            @endif
        </form>

        {{-- KONTENER RESPANSYWNY (pasek przewijania na telefonach) --}}
        <div class="overflow-x-auto w-full">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        {{-- Dodane whitespace-nowrap zapobiega łamaniu tekstu do nowej linii --}}
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase whitespace-nowrap">Nazwa
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase whitespace-nowrap">Opis
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase whitespace-nowrap">
                            Artykułów</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase whitespace-nowrap">Akcje
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 whitespace-nowrap">
                                {{ $category->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 min-w-[200px]">{{ $category->description ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $category->articles_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.article-categories.edit', $category) }}"
                                        class="text-blue-600 hover:text-blue-900 font-bold">Edytuj</a>
                                    <form method="POST" action="{{ route('admin.article-categories.destroy', $category) }}"
                                        onsubmit="return confirm('Usunąć kategorię {{ addslashes($category->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 font-bold">Usuń</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">Brak kategorii. Dodaj pierwszą.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            {{-- Dodane appends(request()->query()) żeby pamiętało wpisane słowo przy zmianie strony --}}
            <div class="px-6 py-4 border-t border-gray-200 bg-white">
                {{ $categories->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection
