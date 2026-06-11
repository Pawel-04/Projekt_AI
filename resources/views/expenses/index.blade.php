@extends('layouts.app')

@section('content')
    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-orange-500">

        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Ewidencja Kosztów</h2>
                <p class="text-sm text-gray-500">Rejestruj faktury zakupowe i wydatki firmowe.</p>
            </div>
            <a href="{{ route('expenses.create') }}"
                class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-4 rounded shadow text-sm transition flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Dodaj wydatek
            </a>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
            <form action="{{ route('expenses.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">

                <div class="flex-1 min-w-[130px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data od</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="flex-1 min-w-[130px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data do</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategoria</label>
                    <select name="category_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <option value="">Wszystkie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontrahent</label>
                    <select name="contractor_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <option value="">Wszyscy</option>
                        <option value="none" {{ ($filters['contractor_id'] ?? '') === 'none' ? 'selected' : '' }}>Osoba
                            fizyczna (Paragon)</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ ($filters['contractor_id'] ?? '') == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->full_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sortuj według</label>
                    <select name="sort_by"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <option value="date_desc" {{ ($filters['sort_by'] ?? '') == 'date_desc' ? 'selected' : '' }}>
                            Najnowsze wpisy</option>
                        <option value="date_asc" {{ ($filters['sort_by'] ?? '') == 'date_asc' ? 'selected' : '' }}>
                            Najstarsze wpisy</option>
                        <option value="amount_desc" {{ ($filters['sort_by'] ?? '') == 'amount_desc' ? 'selected' : '' }}>
                            Najwyższa kwota</option>
                        <option value="amount_asc" {{ ($filters['sort_by'] ?? '') == 'amount_asc' ? 'selected' : '' }}>
                            Najniższa kwota</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded font-medium hover:bg-indigo-700 transition">Szukaj</button>
                    <a href="{{ route('expenses.index') }}"
                        class="bg-gray-100 text-gray-700 px-4 py-2 border border-gray-300 rounded font-medium hover:bg-gray-200 transition">Reset</a>
                </div>

            </form>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm m-4 rounded">
                <p class="font-bold">Sukces!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nr
                            dokumentu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Sprzedawca</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Kwota
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Akcje
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($expenses as $expense)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                {{ \Carbon\Carbon::parse($expense->expense_date)->format('d.m.Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('expenses.show', $expense->id) }}"
                                    class="text-sm font-bold text-indigo-700 hover:underline">
                                    {{ $expense->document_number }}
                                </a>
                                <div class="text-xs text-gray-500">Kategoria: {{ $expense->category->name ?? 'Brak' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $expense->contractor ? $expense->contractor->full_name : 'Brak danych' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600 text-right">
                                - {{ number_format($expense->amount, 2, ',', ' ') }} zł
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex justify-center space-x-3">
                                    <a href="{{ route('expenses.edit', $expense->id) }}"
                                        class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        Edytuj
                                    </a>

                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                                        class="inline m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Czy na pewno chcesz usunąć ten wydatek?')"
                                            class="text-red-600 hover:text-red-900 flex items-center bg-transparent border-none cursor-pointer p-0 font-medium">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Usuń
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-medium text-lg">
                                Brak dodanych kosztów. Kliknij "Dodaj wydatek", aby zacząć.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-white">
            {{ $expenses->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
