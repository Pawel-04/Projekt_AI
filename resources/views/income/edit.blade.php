@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edytuj przychód</h1>
        <p class="text-gray-600 mt-2">Zaktualizuj dane dokumentu i pozycje.</p>
    </div>

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md border-t-4 border-green-500">

        <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-5 mb-8 transition-colors duration-300"
            id="limit-panel">
            <h3 class="text-sm font-bold text-indigo-900 mb-2">Podgląd wpływu na limit (okres: kwartał)</h3>
            <p class="text-sm text-indigo-800 mb-1">
                Suma pozycji: <span id="js-total-amount" class="font-bold text-indigo-900 text-base">0,00 zł</span>
            </p>
            <p class="text-sm text-indigo-800">
                Po zapisie wykorzystanie limitu: <span id="js-limit-percentage"
                    class="font-bold text-indigo-900 text-base">0,00%</span>
            </p>
        </div>

        <form action="{{ route('incomes.update', $income->id) }}" method="POST" id="income-form">
            @csrf
            @method('PUT')

            <input type="hidden" id="base-incomes" value="{{ $otherIncomesSum }}">
            <input type="hidden" id="limit-amount" value="{{ $limit }}">

            <h2 class="text-lg font-bold text-gray-800 border-b border-gray-200 pb-2 mb-6">Dane ogólne</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <div class="flex justify-between items-end mb-2">
                        <label class="block text-gray-700 text-sm font-bold" for="contractor_id">Kontrahent</label>
                        <a href="{{ route('contractors.create', ['from' => 'income']) }}"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">+
                            Dodaj nowego</a>
                    </div>
                    <select name="contractor_id" id="contractor_id"
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 bg-white">
                        <option value="">Osoba fizyczna (Brak / Paragon)</option>
                        @foreach ($contractors as $contractor)
                            <option value="{{ $contractor->id }}"
                                {{ old('contractor_id', $income->contractor_id) == $contractor->id ? 'selected' : '' }}>
                                {{ $contractor->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Numer faktury</label>
                        <input type="text" name="document_number"
                            value="{{ old('document_number', $income->document_number) }}" required
                            class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                    </div>
                    <div class="col-span-2 md:col-start-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Data sprzedaży</label>
                        <input type="date" name="sale_date" value="{{ old('sale_date', $income->sale_date) }}" required
                            max="{{ date('Y-m-d') }}"
                            class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategoria</label>
                    <select name="category_id" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 bg-white mb-1">
                        <option value="">-- Wybierz --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $income->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-500 uppercase">Wybierz lub wpisz kategorię. Jeżeli kategoria nie
                        istnieje, zostanie utworzona.</p>
                </div>
            </div>

            <div class="flex justify-between items-end border-b border-gray-200 pb-2 mb-6">
                <h2 class="text-lg font-bold text-gray-800">Pozycje na dokumencie</h2>
                <button type="button" id="add-item-btn"
                    class="text-sm text-green-600 hover:text-green-800 font-bold transition">
                    Dodaj kolejną pozycję
                </button>
            </div>

            <div id="items-container" class="space-y-4 mb-8">
                @foreach ($income->items as $index => $item)
                    <div
                        class="item-row flex flex-col md:flex-row gap-4 items-end bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                        <div class="flex-1 w-full">
                            <label class="block text-[10px] font-bold text-gray-600 uppercase tracking-wide mb-1">Nazwa
                                usługi / towaru</label>
                            <input type="text" name="items[{{ $index }}][name]" value="{{ $item->name }}"
                                required
                                class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500">
                        </div>

                        <div class="w-full md:w-24">
                            <label
                                class="block text-[10px] font-bold text-gray-600 uppercase tracking-wide mb-1">Ilość</label>
                            <input type="number" name="items[{{ $index }}][quantity]"
                                value="{{ $item->quantity }}" min="1" required
                                class="js-calc-input w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 text-center">
                        </div>

                        <div class="w-full md:w-32">
                            <label
                                class="block text-[10px] font-bold text-gray-600 uppercase tracking-wide mb-1">Cena</label>
                            <input type="number" name="items[{{ $index }}][unit_price]"
                                value="{{ $item->unit_price }}" step="0.01" min="0.01" required
                                class="js-calc-input w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-green-500 text-right">
                        </div>

                        <div class="w-full md:w-auto">
                            <button type="button"
                                class="remove-item-btn {{ $loop->count == 1 ? 'hidden' : '' }} w-full md:w-auto bg-red-50 hover:bg-red-100 text-red-600 font-bold py-2 px-4 rounded transition">
                                Usuń
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                <a href="{{ route('incomes.index') }}" class="text-sm text-gray-500 hover:text-gray-800 transition">
                    &larr; Anuluj
                </a>
                <button type="submit"
                    class="bg-[#10a350] hover:bg-green-700 text-white font-bold py-3 px-8 rounded shadow transition">
                    Zapisz zmiany
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('items-container');
            const addButton = document.getElementById('add-item-btn');

            const totalDisplay = document.getElementById('js-total-amount');
            const percentDisplay = document.getElementById('js-limit-percentage');
            const limitPanel = document.getElementById('limit-panel');

            const baseIncomes = parseFloat(document.getElementById('base-incomes').value) || 0;
            const limitAmount = parseFloat(document.getElementById('limit-amount').value) || 1;

            let itemIndex = {{ $income->items->count() }};

            // Funkcja przeliczająca matematykę na bieżąco
            function recalculateTotals() {
                let currentTotal = 0;
                const rows = container.querySelectorAll('.item-row');

                rows.forEach(row => {
                    const inputs = row.querySelectorAll('.js-calc-input');
                    if (inputs.length === 2) {
                        const qty = parseFloat(inputs[0].value) || 0;
                        const price = parseFloat(inputs[1].value) || 0;
                        currentTotal += (qty * price);
                    }
                });

                // Formatowanie kwoty
                totalDisplay.textContent = currentTotal.toFixed(2).replace('.', ',') + ' zł';

                // Obliczanie procentu
                const newPercentage = ((baseIncomes + currentTotal) / limitAmount) * 100;
                percentDisplay.textContent = newPercentage.toFixed(2).replace('.', ',') + '%';

                // Kolorowanie panelu, jeśli limit zostanie przekroczony
                if (newPercentage > 100) {
                    limitPanel.classList.remove('bg-indigo-50', 'border-indigo-100');
                    limitPanel.classList.add('bg-red-50', 'border-red-200');
                    percentDisplay.classList.remove('text-indigo-900');
                    percentDisplay.classList.add('text-red-700');
                } else {
                    limitPanel.classList.remove('bg-red-50', 'border-red-200');
                    limitPanel.classList.add('bg-indigo-50', 'border-indigo-100');
                    percentDisplay.classList.remove('text-red-700');
                    percentDisplay.classList.add('text-indigo-900');
                }
            }

            // Podpięcie eventów pod dynamiczne pola
            function attachEventListeners(row) {
                const inputs = row.querySelectorAll('.js-calc-input');
                inputs.forEach(input => {
                    input.addEventListener('input', recalculateTotals);
                });

                const removeBtn = row.querySelector('.remove-item-btn');
                removeBtn.addEventListener('click', function() {
                    if (container.querySelectorAll('.item-row').length > 1) {
                        row.remove();
                        recalculateTotals();
                    }
                });
            }

            // Inicjalizacja nasłuchiwania dla obecnych pól
            container.querySelectorAll('.item-row').forEach(row => attachEventListeners(row));
            recalculateTotals(); // Wywołanie startowe

            // Dodawanie nowych wierszy
            addButton.addEventListener('click', function() {
                const firstRow = container.querySelector('.item-row');
                const newRow = firstRow.cloneNode(true);

                const inputs = newRow.querySelectorAll('input');
                inputs.forEach(input => {
                    input.value = '';

                    const oldName = input.getAttribute('name');
                    if (oldName) {
                        const newName = oldName.replace(/\[\d+\]/, `[${itemIndex}]`);
                        input.setAttribute('name', newName);
                    }

                    if (input.type === 'number' && !input.step) {
                        input.value = 1;
                    }
                });

                const removeBtn = newRow.querySelector('.remove-item-btn');
                removeBtn.classList.remove('hidden');

                container.appendChild(newRow);
                attachEventListeners(newRow);
                itemIndex++;
                recalculateTotals();
            });
        });
    </script>
@endsection
