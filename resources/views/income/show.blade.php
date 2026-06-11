@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4 print:hidden">
            <a href="{{ route('incomes.index') }}"
                class="text-gray-500 hover:text-gray-800 font-medium flex items-center transition">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Wróć do listy
            </a>

            <div class="flex space-x-3">
                <button onclick="window.print()"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Drukuj / Zapisz PDF
                </button>
            </div>
        </div>

        <div class="bg-white shadow-xl rounded-lg overflow-hidden border-t-8 border-indigo-600 p-8 md:p-12">

            <div class="flex justify-between items-start border-b border-gray-200 pb-8 mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-wider">Rachunek / Faktura</h1>
                    <p class="text-gray-500 text-lg mt-1">Nr: <span
                            class="font-bold text-gray-800">{{ $income->document_number }}</span></p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Data wystawienia / sprzedaży
                    </p>
                    <p class="text-lg text-gray-900 font-medium">
                        {{ \Carbon\Carbon::parse($income->sale_date)->format('d.m.Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-10">
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Sprzedawca</p>
                    <h3 class="text-lg font-bold text-gray-900">{{ $income->user->name }}</h3>
                    <p class="text-gray-600 mt-1 text-sm leading-relaxed">
                        {{ $income->user->address ?? 'Adres nie podany w ustawieniach' }}<br>
                        Działalność nierejestrowana
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nabywca (Klient)</p>
                    @if ($income->contractor)
                        <h3 class="text-lg font-bold text-gray-900">{{ $income->contractor->full_name }}</h3>
                        <p class="text-gray-600 mt-1 text-sm leading-relaxed">
                            {{ $income->contractor->address }}<br>
                            {{ $income->contractor->tax_id ? 'NIP: ' . $income->contractor->tax_id : '' }}
                        </p>
                    @else
                        <h3 class="text-lg font-bold text-gray-900">Osoba fizyczna</h3>
                        <p class="text-gray-600 mt-1 text-sm">Brak szczegółowych danych</p>
                    @endif
                </div>
            </div>

            <div class="mb-8">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-800 text-sm font-bold text-gray-700 uppercase tracking-wider">
                            <th class="py-3 px-2 w-12">Lp.</th>
                            <th class="py-3 px-2">Nazwa usługi / towaru</th>
                            <th class="py-3 px-2 text-center w-24">Ilość</th>
                            <th class="py-3 px-2 text-right w-32">Cena jedn.</th>
                            <th class="py-3 px-2 text-right w-32">Wartość</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm">
                        @foreach ($income->items as $index => $item)
                            <tr class="border-b border-gray-200">
                                <td class="py-4 px-2 text-gray-500">{{ $loop->iteration }}</td>
                                <td class="py-4 px-2 font-medium text-gray-900">{{ $item->name }}</td>
                                <td class="py-4 px-2 text-center">{{ $item->quantity }} szt.</td>
                                <td class="py-4 px-2 text-right">{{ number_format($item->unit_price, 2, ',', ' ') }} zł
                                </td>
                                <td class="py-4 px-2 text-right font-medium">
                                    {{ number_format($item->quantity * $item->unit_price, 2, ',', ' ') }} zł</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end pt-4">
                <div class="w-full md:w-1/2 lg:w-1/2 bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <div class="flex justify-between items-center mb-2 text-gray-600">
                        <span>Razem brutto:</span>
                        <span>{{ number_format($income->total_amount, 2, ',', ' ') }} zł</span>
                    </div>
                    <div
                        class="flex justify-between items-center text-xl font-extrabold text-gray-900 mt-4 pt-4 border-t border-gray-300">
                        <span>Do zapłaty:</span>
                        <span class="text-indigo-600">{{ number_format($income->total_amount, 2, ',', ' ') }} zł</span>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-gray-200 text-sm text-gray-500">
                <p class="font-bold mb-1">Informacja prawna:</p>
                <p>Dokument wystawiony w ramach działalności nierejestrowanej. Zwolnienie z VAT na podstawie art. 113 ust. 1
                    ustawy o podatku od towarów i usług.</p>
            </div>

        </div>
    </div>
@endsection
