@extends('layouts.app')

@section('content')
    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-indigo-500">

        <div
            class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Baza Kontrahentów</h2>
                <p class="text-sm text-gray-500">Zarządzaj swoimi klientami i filtruj listę.</p>
            </div>
            <a href="{{ route('contractors.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow text-sm transition whitespace-nowrap">
                + Dodaj Kontrahenta
            </a>
        </div>

        <div class="p-4 bg-white border-b border-gray-200">
            <form action="{{ route('contractors.index') }}" method="GET" class="flex items-center w-full max-w-md relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Szukaj po nazwie, NIP lub e-mailu..."
                    class="pl-10 shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit"
                    class="ml-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 border border-gray-300 rounded-lg shadow-sm transition">
                    Filtruj
                </button>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nazwa
                            Klienta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontakt
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Adres
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Akcje
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($contractors as $contractor)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <a href="{{ route('contractors.show', $contractor->id) }}"
                                    class="text-indigo-600 hover:text-indigo-900 hover:underline">
                                    {{ $contractor->full_name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $contractor->tax_id ?? 'Brak NIP' }} </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $contractor->email ?? 'Brak e-mail' }}</div>
                                <div class="text-xs text-gray-500">{{ $contractor->phone ?? 'Brak telefonu' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $contractor->address ?? 'Brak adresu' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end space-x-3">
                                    <a href="{{ route('contractors.edit', $contractor->id) }}"
                                        class="text-indigo-600 hover:text-indigo-900 font-bold">Edytuj</a>

                                    <form action="{{ route('contractors.destroy', $contractor->id) }}" method="POST"
                                        class="inline m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Czy na pewno chcesz usunąć tego kontrahenta?')"
                                            class="text-red-500 hover:text-red-700 bg-transparent border-none cursor-pointer p-0 font-bold">
                                            Usuń
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-medium text-lg">
                                Brak kontrahentów w bazie. Kliknij "+ Dodaj Kontrahenta", aby zacząć.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white">
            {{ $contractors->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
