@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Uproszczona Ewidencja Sprzedaży</h1>
        <p class="text-gray-600 mt-2">Generuj dokumenty i filtruj dane według potrzeb kontrolnych.</p>
    </div>

    <div>

        <div class="lg:col-span-2">
            <div class="bg-white p-8 rounded-lg shadow-md border-t-4 border-red-500">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Generuj Ewidencję</h2>

                <form action="{{ route('reports.generate') }}" method="POST" id="export-form">
                    @csrf

                    <div class="mb-6 pb-6 border-b border-gray-200">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="period_type">Jakiego okresu ma
                            dotyczyć ewidencja?</label>
                        <select id="period_type" name="period_type"
                            class="w-full py-3 px-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 bg-gray-50 text-gray-800 font-medium cursor-pointer">
                            <option value="month" {{ request('period_type', 'month') == 'month' ? 'selected' : '' }}>
                                Konkretny miesiąc</option>
                            <option value="quarter" {{ request('period_type') == 'quarter' ? 'selected' : '' }}>Kwartał
                            </option>
                            <option value="year" {{ request('period_type') == 'year' ? 'selected' : '' }}>Cały rok
                            </option>
                            <option value="custom" {{ request('period_type') == 'custom' ? 'selected' : '' }}>Dowolny zakres
                                dat</option>
                        </select>
                    </div>

                    <div id="filter_month" class="filter-group grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Miesiąc</label>
                            <select name="month"
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 bg-white">
                                <option value="01" {{ request('month') == '01' ? 'selected' : '' }}>Styczeń</option>
                                <option value="02" {{ request('month') == '02' ? 'selected' : '' }}>Luty</option>
                                <option value="03" {{ request('month') == '03' ? 'selected' : '' }}>Marzec</option>
                                <option value="04" {{ request('month') == '04' ? 'selected' : '' }}>Kwiecień</option>
                                <option value="05" {{ request('month', '05') == '05' ? 'selected' : '' }}>Maj</option>
                                <option value="06" {{ request('month') == '06' ? 'selected' : '' }}>Czerwiec</option>
                                <option value="07" {{ request('month') == '07' ? 'selected' : '' }}>Lipiec</option>
                                <option value="08" {{ request('month') == '08' ? 'selected' : '' }}>Sierpień</option>
                                <option value="09" {{ request('month') == '09' ? 'selected' : '' }}>Wrzesień</option>
                                <option value="10" {{ request('month') == '10' ? 'selected' : '' }}>Październik
                                </option>
                                <option value="11" {{ request('month') == '11' ? 'selected' : '' }}>Listopad</option>
                                <option value="12" {{ request('month') == '12' ? 'selected' : '' }}>Grudzień</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Rok</label>
                            <select name="year_for_month"
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 bg-white">
                                <option value="2025" {{ request('year_for_month') == '2025' ? 'selected' : '' }}>2025
                                </option>
                                <option value="2026" {{ request('year_for_month', '2026') == '2026' ? 'selected' : '' }}>
                                    2026</option>
                            </select>
                        </div>
                    </div>

                    <div id="filter_quarter" class="filter-group grid-cols-1 md:grid-cols-2 gap-6 mb-6 hidden">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kwartał</label>
                            <select name="quarter"
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 bg-white">
                                <option value="1" {{ request('quarter') == '1' ? 'selected' : '' }}>I Kwartał
                                    (Sty-Mar)</option>
                                <option value="2" {{ request('quarter', '2') == '2' ? 'selected' : '' }}>II Kwartał
                                    (Kwi-Cze)</option>
                                <option value="3" {{ request('quarter') == '3' ? 'selected' : '' }}>III Kwartał
                                    (Lip-Wrz)</option>
                                <option value="4" {{ request('quarter') == '4' ? 'selected' : '' }}>IV Kwartał
                                    (Paź-Gru)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Rok</label>
                            <select name="year_for_quarter"
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 bg-white">
                                <option value="2025" {{ request('year_for_quarter') == '2025' ? 'selected' : '' }}>2025
                                </option>
                                <option value="2026"
                                    {{ request('year_for_quarter', '2026') == '2026' ? 'selected' : '' }}>2026</option>
                            </select>
                        </div>
                    </div>

                    <div id="filter_year" class="filter-group mb-6 hidden">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Wybierz rok</label>
                        <select name="year_only"
                            class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500 bg-white">
                            <option value="2025" {{ request('year_only') == '2025' ? 'selected' : '' }}>2025</option>
                            <option value="2026" {{ request('year_only', '2026') == '2026' ? 'selected' : '' }}>2026
                            </option>
                        </select>
                    </div>

                    <div id="filter_custom" class="filter-group grid-cols-1 md:grid-cols-2 gap-6 mb-6 hidden">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Od dnia</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Do dnia</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-red-500">
                        </div>
                    </div>

                    <div class="mb-8 pt-6 border-t border-gray-200">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Filtruj po kategorii (opcjonalnie)</label>
                        <select name="category_id"
                            class="w-full py-2 px-3 border border-gray-300 rounded bg-white focus:ring-2 focus:ring-red-500">
                            <option value="">-- Wszystkie przychody --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" name="action" value="preview"
                            class="w-full sm:w-1/2 bg-gray-100 hover:bg-gray-200 text-gray-800 border border-gray-300 font-bold py-4 px-4 rounded-lg shadow-sm transition flex items-center justify-center text-md">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                </path>
                            </svg>
                            Podgląd na ekranie
                        </button>

                        <button type="submit" name="action" value="pdf"
                            class="w-full sm:w-1/2 bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-4 rounded-lg shadow-lg transition flex items-center justify-center text-md">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Pobierz PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>


    </div>

    @if (isset($showPreview) && $showPreview)
        <div id="preview-section" class="mt-12 mb-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center justify-between">
                Podgląd dokumentu
                <button type="button" onclick="document.getElementById('preview-section').style.display='none'"
                    class="text-sm font-normal text-gray-500 hover:text-red-500 underline">Zamknij podgląd</button>
            </h2>

            <div class="bg-white mx-auto shadow-2xl"
                style="max-width: 210mm; min-height: 297mm; padding: clamp(12px, 5vw, 20mm);">
                <div class="text-center mb-10">
                    <h1 class="text-2xl font-bold uppercase tracking-wider mb-2">Uproszczona Ewidencja Sprzedaży</h1>
                    <p class="text-gray-600">za okres: <span
                            class="font-bold text-gray-800">{{ ucfirst($periodName) }}</span>
                    </p>
                </div>

                <div class="mb-8 text-sm">
                    <p><span class="font-bold w-32 inline-block">Podatnik:</span> {{ Auth::user()->name }}</p>
                    <p><span class="font-bold w-32 inline-block">Adres:</span>
                        {{ Auth::user()->address ?? '......................................................' }}</p>
                </div>

                <div class="overflow-x-auto -mx-2">
                    <table class="w-full text-left border-collapse mb-8 text-sm" style="min-width: 480px;">
                        <thead>
                            <tr>
                                <th class="border border-gray-400 p-2 bg-gray-100 font-bold w-12 text-center">Lp.</th>
                                <th class="border border-gray-400 p-2 bg-gray-100 font-bold w-32">Data sprzedaży</th>
                                <th class="border border-gray-400 p-2 bg-gray-100 font-bold">Nr dokumentu</th>
                                <th class="border border-gray-400 p-2 bg-gray-100 font-bold text-right">Kwota (PLN)</th>
                                <th class="border border-gray-400 p-2 bg-gray-100 font-bold text-right">Narastająco</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($incomes as $index => $income)
                                <tr>
                                    <td class="border border-gray-400 p-2 text-center">{{ $index + 1 }}</td>
                                    <td class="border border-gray-400 p-2">
                                        {{ \Carbon\Carbon::parse($income->sale_date)->format('d.m.Y') }}</td>
                                    <td class="border border-gray-400 p-2">{{ $income->document_number ?? 'Brak numeru' }}
                                    </td>
                                    <td class="border border-gray-400 p-2 text-right">
                                        {{ number_format($income->total_amount, 2, ',', ' ') }}</td>
                                    <td class="border border-gray-400 p-2 text-right">
                                        {{ number_format($income->running_total, 2, ',', ' ') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border border-gray-400 p-6 text-center text-gray-500">Brak
                                        przychodów w wybranym okresie.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="border border-gray-400 p-2 text-right font-bold bg-gray-50">Suma
                                    w
                                    okresie:</td>
                                <td class="border border-gray-400 p-2 text-right font-bold bg-gray-50 text-lg">
                                    {{ number_format($totalInPeriod, 2, ',', ' ') }}</td>
                                <td class="border border-gray-400 p-2 bg-gray-50"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-16 pt-8 flex justify-between text-sm">
                    <div class="text-center w-48 border-t border-gray-400 pt-2">(miejscowość, data)</div>
                    <div class="text-center w-48 border-t border-gray-400 pt-2">(podpis podatnika)</div>
                </div>

            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const periodTypeSelect = document.getElementById('period_type');
            const filterGroups = {
                'month': document.getElementById('filter_month'),
                'quarter': document.getElementById('filter_quarter'),
                'year': document.getElementById('filter_year'),
                'custom': document.getElementById('filter_custom')
            };

            function updateFormFields() {
                const selectedValue = periodTypeSelect.value;
                for (const key in filterGroups) {
                    if (filterGroups[key]) filterGroups[key].classList.add('hidden');
                }
                if (filterGroups[selectedValue]) {
                    filterGroups[selectedValue].classList.remove('hidden');
                }
            }

            periodTypeSelect.addEventListener('change', updateFormFields);
            updateFormFields();

            // Automatyczne przewinięcie strony do wygenerowanego podglądu
            const previewSection = document.getElementById('preview-section');
            if (previewSection) {
                previewSection.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    </script>
@endsection
