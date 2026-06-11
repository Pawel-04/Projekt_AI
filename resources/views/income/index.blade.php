@extends('layouts.app')

@section('content')
    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-indigo-500">

        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Ewidencja Przychodów</h2>
            <a href="{{ route('incomes.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow text-sm transition">
                + Nowy wpis
            </a>
        </div>

        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
            <form action="{{ route('incomes.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">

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
                            fizyczna (Brak kontrahenta)</option>

                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ ($filters['contractor_id'] ?? '') == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->full_name }}
                            </option>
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
                    <a href="{{ route('incomes.index') }}"
                        class="bg-gray-100 text-gray-700 px-4 py-2 border border-gray-300 rounded font-medium hover:bg-gray-200 transition">Reset</a>
                </div>

            </form>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm">
                <p class="font-bold">Sukces!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('warning'))
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 shadow-sm">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <svg class="h-5 w-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-bold text-yellow-800">
                            {{ session('warning') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nr
                            dokumentu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klient
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Kwota
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Akcje
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($incomes as $income)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                {{ \Carbon\Carbon::parse($income->sale_date)->format('d.m.Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('incomes.show', $income->id) }}"
                                    class="text-sm font-bold text-indigo-600 hover:text-indigo-900 hover:underline flex items-center group">
                                    {{ $income->document_number }}
                                    <svg class="w-4 h-4 ml-1 opacity-0 group-hover:opacity-100 transition" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                </a>
                                <span class="text-xs text-gray-400">Kategoria:
                                    {{ $income->category->name ?? 'Brak' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $income->contractor ? $income->contractor->full_name : 'Osoba fizyczna' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600 text-right">
                                {{ number_format($income->total_amount, 2, ',', ' ') }} zł
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex justify-center space-x-3">
                                    <a href="{{ route('incomes.edit', $income->id) }}"
                                        class="text-indigo-600 hover:text-indigo-900 flex items-center"> <svg
                                            class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        Edytuj
                                    </a>

                                    <form action="{{ route('incomes.destroy', $income->id) }}" method="POST"
                                        class="inline m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Czy na pewno chcesz usunąć ten wpis?')"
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
                                Brak wpisów w ewidencji. Kliknij "Nowy wpis", aby zacząć.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white">
            {{ $incomes->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
