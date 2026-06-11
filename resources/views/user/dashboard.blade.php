@extends('layouts.app')

@section('content')
    <!-- Nagłówek -->
    <div class="mb-8 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Panel główny</h1>
        <div class="space-x-2">
            <a href="{{ route('incomes.create') }}"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-5 rounded-lg shadow-md transition">
                + Dodaj przychód
            </a>
        </div>
    </div>

    <!-- Ważne informacje -->
    <div class="bg-indigo-50 rounded-xl p-6 mb-8 border border-indigo-100">
        <h2 class="text-lg font-bold text-indigo-900 mb-2">Ważne informacje o działalności nierejestrowanej</h2>
        <ul class="list-disc pl-5 text-indigo-800 text-sm space-y-1">
            <li>Limit przychodów zależy od ustawień systemowych (płaca minimalna × mnożnik).</li>
            <li>Prowadź ewidencję sprzedaży — sekcja <a href="/ewidencja" class="underline font-semibold">Ewidencja</a>.</li>
            <li>Przeczytaj porady na stronie głównej w sekcji artykułów.</li>
        </ul>
    </div>

    <!-- Kontrola limitu -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-1">Kontrola limitu</h2>
        @php
            $periodLabel = match ($limitPeriod) {
                'month' => 'miesiąc',
                'year' => 'rok',
                default => 'kwartał',
            };
            $multiplier = $limit / ($limit / round($limit / 4806, 2));
        @endphp
        <p class="text-sm text-gray-500 mb-6">
            Okres rozliczeniowy: <strong>{{ $periodLabel }}</strong>.
            Limit: <strong>{{ number_format($limit, 2, ',', ' ') }} zł</strong>
            (obliczony na podstawie aktualnych ustawień systemowych).
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm mb-4">
            <div class="bg-indigo-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Zarobiono</p>
                <p class="text-xl font-bold text-indigo-600">{{ number_format($periodIncomes, 2, ',', ' ') }} zł</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Limit okresu</p>
                <p class="text-xl font-bold text-gray-900">{{ number_format($limit, 2, ',', ' ') }} zł</p>
            </div>
            @if ($isLimitExceeded)
                <div class="bg-red-50 rounded-lg p-3 text-center">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Przekroczono o</p>
                    <p class="text-xl font-bold text-red-600">{{ number_format($limitDifference, 2, ',', ' ') }} zł</p>
                </div>
            @else
                <div class="bg-green-50 rounded-lg p-3 text-center">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Pozostało</p>
                    <p class="text-xl font-bold text-green-600">{{ number_format($limitDifference, 2, ',', ' ') }} zł</p>
                </div>
            @endif
        </div>

        <!-- Pasek postępu (Zmienia kolor na czerwony przy przekroczeniu) -->
        <div class="w-full bg-gray-100 rounded-full h-8 mb-8 flex relative overflow-hidden">
            <div class="{{ $isLimitExceeded ? 'bg-red-500' : 'bg-indigo-500' }} h-8 rounded-full flex items-center justify-center transition-all duration-1000 ease-in-out"
                style="width: {{ min(100, $limitPercentage) }}%">
                <span class="text-white font-bold text-xs px-2">{{ number_format($limitPercentage, 2, ',', '') }}%</span>
            </div>
        </div>

        <!-- Statystyki pod paskiem -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-gray-100">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-1">Koszty w okresie</p>
                <p class="text-xl font-bold text-red-600">{{ number_format($periodExpenses, 2, ',', ' ') }} zł</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-1">Zysk netto (okres)</p>
                <p class="text-xl font-bold text-green-600">{{ number_format($netProfit, 2, ',', ' ') }} zł</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-1">Przychody w roku</p>
                <p class="text-xl font-bold text-indigo-900">{{ number_format($yearIncomes, 2, ',', ' ') }} zł</p>
            </div>
        </div>
    </div>

    <!-- Dolna sekcja: Wykres i Ostatnie wpisy -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Wykres miesięczny (Chart.js) -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Przychody w roku {{ $currentYear }}</h3>
                    <p class="text-sm text-gray-500">Zestawienie miesięczne.</p>
                </div>
            </div>

            <div class="relative w-full" style="height: 260px;">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('incomeChart').getContext('2d');

                const monthlyData = [
                    {{ $monthlyIncomes[1] }},
                    {{ $monthlyIncomes[2] }},
                    {{ $monthlyIncomes[3] }},
                    {{ $monthlyIncomes[4] }},
                    {{ $monthlyIncomes[5] }},
                    {{ $monthlyIncomes[6] }},
                    {{ $monthlyIncomes[7] }},
                    {{ $monthlyIncomes[8] }},
                    {{ $monthlyIncomes[9] }},
                    {{ $monthlyIncomes[10] }},
                    {{ $monthlyIncomes[11] }},
                    {{ $monthlyIncomes[12] }}
                ];

                const currentMonth = {{ $now->month }};

                const backgroundColors = monthlyData.map((_, index) =>
                    index + 1 === currentMonth ? '#4f46e5' : '#a5b4fc'
                );

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Sty', 'Lut', 'Mar', 'Kwi', 'Maj', 'Cze', 'Lip', 'Sie', 'Wrz', 'Paź', 'Lis',
                            'Gru'
                        ],
                        datasets: [{
                            label: 'Przychody (zł)',
                            data: monthlyData,
                            backgroundColor: backgroundColors,
                            borderRadius: 6,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const value = context.parsed.y;
                                        return ' ' + value.toFixed(2).replace('.', ',').replace(
                                            /\B(?=(\d{3})+(?!\d))/g, ' ') + ' zł';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString('pl-PL') + ' zł';
                                    }
                                },
                                grid: {
                                    color: '#f3f4f6'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            });
        </script>

        <!-- Ostatnie wpisy -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Ostatnie wpisy</h3>
            <ul class="divide-y divide-gray-100">
                @forelse($recentIncomes as $income)
                    <li class="py-3 flex justify-between items-center group">
                        <div>
                            <!-- Wyświetla kategorię lub opis -->
                            <p class="text-sm font-bold text-gray-800 group-hover:text-indigo-600 transition">
                                {{ $income->category->name ?? ($income->description ?? 'Przychód nr ' . $income->document_number) }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $income->contractor->full_name ?? 'Brak kontrahenta' }} —
                                {{ \Carbon\Carbon::parse($income->sale_date)->format('d.m.Y') }}
                            </p>
                        </div>
                        <span class="text-sm font-bold text-green-600 bg-green-50 px-2 py-1 rounded">
                            + {{ number_format($income->total_amount, 2, ',', ' ') }} zł
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-center text-sm text-gray-500">
                        Brak wpisów w ewidencji.
                    </li>
                @endforelse
            </ul>
        </div>

    </div>
@endsection
