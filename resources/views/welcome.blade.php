@extends('layouts.public')

@section('content')
    <div class="bg-indigo-50 py-20 px-4 text-center border-b border-indigo-100">
        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 mb-6 tracking-tight">
            Prowadź biznes <span class="text-indigo-600">bez stresu</span>
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto mb-10">
            Wystawiaj faktury, pilnuj limitów i czytaj najnowsze porady o działalności nierejestrowanej.
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg text-lg transition">Załóż
                konto</a>
            <a href="#artykuly"
                class="bg-white hover:bg-gray-50 text-indigo-600 font-bold py-3 px-8 rounded-lg shadow border border-gray-200 text-lg transition">Czytaj
                bloga</a>
        </div>
    </div>

    <div id="artykuly" class="max-w-7xl mx-auto py-16 px-4">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Najnowsze przepisy i porady</h2>
            <p class="text-gray-500 mt-2">Bądź na bieżąco. Artykuły pisane przez naszych ekspertów.</p>
        </div>

        {{-- Filtr kategorii --}}
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <a href="{{ route('welcome') }}#artykuly"
                class="px-4 py-2 rounded-full text-sm font-bold border transition
                    {{ !request('category') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-300 hover:border-indigo-400' }}">
                Wszystkie
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('welcome', ['category' => $cat->id]) }}#artykuly"
                    class="px-4 py-2 rounded-full text-sm font-bold border transition
                        {{ request('category') == $cat->id
                            ? 'bg-indigo-600 text-white border-indigo-600'
                            : 'bg-white text-gray-600 border-gray-300 hover:border-indigo-400' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $article)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="h-48 bg-gray-200 overflow-hidden">
                        @if ($article->image_path)
                            <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <span
                            class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full mb-3 uppercase tracking-wide">
                            {{ $article->articleCategory?->name ?? '—' }}
                        </span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 leading-tight">
                            {{ $article->title }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ Str::limit(strip_tags($article->content), 150) }}
                        </p>
                        <a href="{{ route('articles.show', $article) }}"
                            class="text-indigo-600 hover:text-indigo-800 font-bold text-sm flex items-center transition">
                            Czytaj cały artykuł
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500">
                    Brak artykułów. Zajrzyj wkrótce.
                </div>
            @endforelse
        </div>
        <div class="mt-12 flex justify-center">
            {{ $articles->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
