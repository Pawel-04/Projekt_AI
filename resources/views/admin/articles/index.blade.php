@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Zarządzanie artykułami</h1>
            <p class="text-gray-600 mt-2">Artykuły są widoczne publicznie na stronie głównej.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-2 px-4 rounded shadow">
            + Dodaj artykuł
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-yellow-400">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tytuł</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kategoria</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Data publikacji</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Akcje</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($articles as $article)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 max-w-xs truncate">{{ $article->title }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $article->articleCategory->name ?? 'Brak kategorii' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $article->created_at->format('d.m.Y') }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                        class="text-blue-600 hover:text-blue-900 font-bold whitespace-nowrap">Edytuj</a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                        onsubmit="return confirm('Czy na pewno chcesz usunąć ten artykuł?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 font-bold whitespace-nowrap">Usuń</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">Brak artykułów. Dodaj pierwszy
                                artykuł.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
@endsection
