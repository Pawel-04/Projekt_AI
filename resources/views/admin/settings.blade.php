@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Ustawienia globalne systemu</h1>
        <p class="text-gray-600 mt-2">Zmiany tutaj natychmiast wpływają na kalkulacje u wszystkich użytkowników.</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-lg shadow-md border-t-4 border-yellow-500 max-w-3xl">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Kalkulator limitu działalności nierejestrowanej</h2>

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                <!-- Płaca minimalna -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Płaca minimalna</label>
                    <div class="flex items-center">
                        <input type="number" name="min_wage" step="0.01" min="1"
                            value="{{ old('min_wage', $settings['min_wage']->setting_value ?? '4806.00') }}"
                            class="shadow-sm border border-gray-300 rounded-l w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <span
                            class="bg-gray-200 border border-l-0 border-gray-300 rounded-r py-3 px-4 font-bold text-gray-600">PLN</span>
                    </div>
                </div>

                <!-- Mnożnik -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Mnożnik limitu</label>
                    <div class="flex items-center">
                        <input type="number" name="income_limit_multiplier" step="0.01" min="0.01" max="10"
                            value="{{ old('income_limit_multiplier', $settings['income_limit_multiplier']->setting_value ?? '2.25') }}"
                            class="shadow-sm border border-gray-300 rounded-l w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <span
                            class="bg-gray-200 border border-l-0 border-gray-300 rounded-r py-3 px-4 font-bold text-gray-600">x</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Np. 2.25 oznacza 225% płacy minimalnej</p>
                </div>

                <!-- Okres rozliczeniowy -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Okres rozliczeniowy</label>
                    <select name="limit_period"
                        class="shadow-sm border border-gray-300 rounded w-full py-3 px-4 text-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                        <option value="month"
                            {{ ($settings['limit_period']->setting_value ?? '') === 'month' ? 'selected' : '' }}>
                            Miesięczny
                        </option>
                        <option value="quarter"
                            {{ ($settings['limit_period']->setting_value ?? 'quarter') === 'quarter' ? 'selected' : '' }}>
                            Kwartalny
                        </option>
                        <option value="year"
                            {{ ($settings['limit_period']->setting_value ?? '') === 'year' ? 'selected' : '' }}>
                            Roczny
                        </option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Definiuje jak system grupuje przychody przy obliczaniu limitu.</p>
                </div>
            </div>

            <!-- Symulacja -->
            @php
                $minWage = (float) ($settings['min_wage']->setting_value ?? 4806.0);
                $multiplier = (float) ($settings['income_limit_multiplier']->setting_value ?? 2.25);
                $calculatedLimit = $minWage * $multiplier;
            @endphp
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 text-sm text-blue-700">
                <strong>Aktualny limit:</strong> {{ number_format($calculatedLimit, 2, ',', ' ') }} PLN
                ({{ number_format($minWage, 2, ',', ' ') }} zł × {{ $multiplier }})
            </div>

            <div class="pt-4 border-t border-gray-200 flex justify-end">
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded shadow-lg">
                    Zapisz konfigurację
                </button>
            </div>
        </form>
    </div>
@endsection
