@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Ustawienia Konta</h1>
        <p class="text-gray-600 mt-2">Uzupełnij swoje dane, które będą widoczne na ewidencji sprzedaży oraz fakturach.</p>
    </div>

    <div class="max-w-4xl mx-auto py-8">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Dane firmy/użytkownika</h2>
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nazwa (lub Imię i Nazwisko)</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="mt-1 w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Adres</label>
                    <textarea name="address" rows="3"
                        class="mt-1 w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded font-medium hover:bg-indigo-700">Zapisz dane</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Zmiana hasła</h2>
            <form action="{{ route('settings.updatePassword') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Obecne hasło</label>
                    <input type="password" name="current_password"
                        class="mt-1 w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                    @error('current_password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nowe hasło</label>
                    <input type="password" name="password"
                        class="mt-1 w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Potwierdź nowe hasło</label>
                    <input type="password" name="password_confirmation"
                        class="mt-1 w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded font-medium hover:bg-gray-900">Zmień
                    hasło</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-red-200 mt-8">
            <h2 class="text-xl font-semibold mb-1 text-red-700">Usuń konto</h2>
            <p class="text-sm text-gray-500 mb-6">
                Operacja jest <strong>nieodwracalna</strong>. Usunięte zostaną wszystkie Twoje dane:
                przychody, koszty, kontrahenci i kategorie.
            </p>

            {{-- Formularz schowany — pojawia się po kliknięciu przycisku --}}
            <div id="delete-account-toggle" class="{{ $errors->has('password') ? 'hidden' : '' }}">
                <button type="button"
                    onclick="document.getElementById('delete-account-form').classList.remove('hidden'); this.classList.add('hidden');"
                    class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded transition">
                    Usuń moje konto
                </button>
            </div>

            <div id="delete-account-form" class="{{ $errors->has('password') ? '' : 'hidden' }}">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <p class="text-sm font-bold text-red-800">⚠️ Potwierdź hasłem — tego nie można cofnąć.</p>
                </div>

                <form action="{{ route('settings.deleteAccount') }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Twoje obecne hasło</label>
                        <input type="password" name="password" required placeholder="Wpisz hasło aby potwierdzić"
                            class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-red-500 @error('password') border-red-500 @enderror">
                        @error('password')
                            <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                            onclick="return confirm('Ostatnie ostrzeżenie: czy na pewno chcesz trwale usunąć konto i wszystkie dane?')"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded transition">
                            Tak, usuń moje konto na zawsze
                        </button>
                        <button type="button"
                            onclick="document.getElementById('delete-account-form').classList.add('hidden'); document.getElementById('delete-account-toggle').classList.remove('hidden');"
                            class="text-gray-500 hover:text-gray-700 text-sm font-medium transition">
                            Anuluj
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
