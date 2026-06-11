@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Pulpit Administratora</h1>
        <p class="text-gray-600 mt-2">Szybki rzut oka na to, co dzieje się w systemie.</p>
    </div>

    <!-- Statystyki -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Użytkownicy</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Administratorzy</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalAdmins }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Przychody w systemie</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalIncomes }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Aktualna płaca minimalna</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ number_format($minWage, 2, ',', ' ') }} zł</p>
        </div>
    </div>

    <!-- Ostatnio zarejestrowani użytkownicy -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">Ostatnio zarejestrowani użytkownicy</h2>
            <a href="{{ route('admin.users') }}" class="text-blue-600 hover:underline text-sm">Zobacz wszystkich →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Imię i nazwisko</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rola</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data rejestracji</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Akcje</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recentUsers as $user)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if ($user->role === 'admin')
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Admin</span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Użytkownik</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at->format('d.m.Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="text-blue-600 hover:underline">Edytuj</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Brak użytkowników w systemie.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
