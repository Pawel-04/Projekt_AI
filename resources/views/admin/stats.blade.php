@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Statystyki systemu</h1>
        <p class="text-gray-600 mt-2">Przegląd aktywności wszystkich użytkowników w systemie.</p>
    </div>

    {{-- Karty podsumowania --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Łączne przychody w systemie</h3>
            <p class="text-3xl font-bold text-green-700 mt-2">{{ number_format($totalSystemIncomes, 2, ',', ' ') }} zł</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Łączne koszty w systemie</h3>
            <p class="text-3xl font-bold text-red-700 mt-2">{{ number_format($totalSystemExpenses, 2, ',', ' ') }} zł</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Śr. przychód na użytkownika</h3>
            <p class="text-3xl font-bold text-indigo-700 mt-2">{{ number_format($avgIncomePerUser, 2, ',', ' ') }} zł</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

        {{-- Wykres miesięczny --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Przychody w systemie — {{ now()->year }} r.</h2>
            <div style="height: 280px;">
                <canvas id="adminChart"></canvas>
            </div>
        </div>

        {{-- Top kategorie --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Top 5 kategorii przychodów</h2>
            @forelse($topCategories as $cat)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-0">
                    <span class="text-sm font-medium text-gray-700">{{ $cat->name }}</span>
                    <span class="text-sm font-bold text-indigo-600">{{ $cat->incomes_count }} faktur</span>
                </div>
            @empty
                <p class="text-gray-400 text-sm">Brak danych.</p>
            @endforelse
        </div>
    </div>

    {{-- Ranking użytkowników --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800">Ranking użytkowników wg przychodów</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">
                            Użytkownik</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase whitespace-nowrap">
                            Łączne przychody</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase whitespace-nowrap">
                            Łączne koszty</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Bilans</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($userRanking as $i => $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-bold text-gray-500">{{ $i + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 whitespace-nowrap">{{ $user->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600 text-right whitespace-nowrap">
                                {{ number_format($user->incomes_sum_total_amount ?? 0, 2, ',', ' ') }} zł
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-red-600 text-right whitespace-nowrap">
                                {{ number_format($user->expenses_sum_amount ?? 0, 2, ',', ' ') }} zł
                            </td>
                            <td
                                class="px-6 py-4 text-sm font-bold text-right whitespace-nowrap
                            {{ ($user->incomes_sum_total_amount ?? 0) - ($user->expenses_sum_amount ?? 0) >= 0 ? 'text-indigo-600' : 'text-red-600' }}">
                                {{ number_format(($user->incomes_sum_total_amount ?? 0) - ($user->expenses_sum_amount ?? 0), 2, ',', ' ') }}
                                zł
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Brak danych.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('adminChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Sty', 'Lut', 'Mar', 'Kwi', 'Maj', 'Cze', 'Lip', 'Sie', 'Wrz', 'Paź', 'Lis', 'Gru'],
                datasets: [{
                    label: 'Przychody (zł)',
                    data: @json(array_values($monthlyData)),
                    backgroundColor: 'rgba(99, 102, 241, 0.7)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
