@extends('layouts.app')

@section('content')
    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-indigo-500">

        <div
            class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Słownik Kategorii</h2>
                <p class="text-sm text-gray-500">Zarządzaj kategoriami przychodów i kosztów.</p>
            </div>
            <a href="{{ route('categories.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow text-sm transition whitespace-nowrap">
                + Dodaj kategorię
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm m-4 rounded">
                <p class="font-bold">Sukces!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Filtry --}}
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <form method="GET" action="{{ route('categories.index') }}" class="flex flex-wrap gap-3 items-end">

                <div class="flex-1 min-w-48">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Szukaj po nazwie</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="np. Usługi IT..."
                        class="w-full py-2 px-3 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-indigo-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Typ</label>
                    <select name="type"
                        class="py-2 px-3 border border-gray-300 rounded text-sm focus:ring-2 focus:ring-indigo-400">
                        <option value="">Wszystkie</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Przychód</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Koszt</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                        Filtruj
                    </button>
                    <a href="{{ route('categories.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded text-sm transition">
                        Resetuj
                    </a>
                </div>

            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nazwa
                            Kategorii</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Typ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data
                            dodania</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Akcje
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                {{ $category->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($category->type === 'income')
                                    <span
                                        class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full border border-green-200">
                                        Przychód
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full border border-red-200">
                                        Koszt
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $category->created_at->format('d.m.Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                        class="text-indigo-600 hover:text-indigo-900 font-bold">Edytuj</a>

                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                        class="inline m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Czy na pewno chcesz usunąć tę kategorię?')"
                                            class="text-red-500 hover:text-red-700 bg-transparent border-none cursor-pointer p-0 font-bold">
                                            Usuń
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 font-medium text-lg">
                                Brak kategorii w bazie. Kliknij "+ Dodaj kategorię", aby zacząć.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white">
            {{ $categories->appends(request()->query())->links() }} </div>

    </div>
@endsection
