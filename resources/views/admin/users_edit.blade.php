@extends('layouts.admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edycja użytkownika</h1>
        <p class="text-gray-600 mt-2">Edytujesz konto: <strong>{{ $user->name }}</strong></p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <!-- Imię i nazwisko -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Imię i nazwisko</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adres email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Adres -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adres</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Rola -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Rola</label>
                <select name="role"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Użytkownik</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator
                    </option>
                </select>
            </div>

            <!-- Nowe hasło (opcjonalne) -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nowe hasło <span
                        class="text-gray-400 font-normal">(pozostaw puste jeśli bez zmian)</span></label>
                <input type="password" name="password"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Potwierdzenie hasła -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Potwierdź nowe hasło</label>
                <input type="password" name="password_confirmation"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <!-- Przyciski -->
            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Zapisz zmiany
                </button>
                <a href="{{ route('admin.users') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-6 rounded">
                    Anuluj
                </a>
            </div>
        </form>
    </div>
@endsection
