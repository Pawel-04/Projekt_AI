@extends('layouts.public')

@section('content')
    <div class="bg-gray-900 text-white py-16 px-4">
        <div class="max-w-3xl mx-auto text-center">
            <span
                class="inline-block px-3 py-1 bg-yellow-500 text-gray-900 text-sm font-bold rounded-full mb-4 uppercase tracking-wide">
                {{ $article->articleCategory?->name ?? '—' }}
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">
                {{ $article->title }}
            </h1>
            <div class="flex items-center justify-center text-gray-400 text-sm space-x-4">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Opublikowano: {{ $article->created_at->format('d.m.Y') }}
                </span>
            </div>
        </div>
    </div>

    @if ($article->image_path)
        <div class="max-w-3xl mx-auto px-4 -mt-8">
            <img src="{{ Storage::url($article->image_path) }}" alt="{{ $article->title }}"
                class="w-full h-72 object-cover rounded-xl shadow-lg">
        </div>
    @endif

    <div class="max-w-3xl mx-auto py-12 px-4">
        <article class="text-gray-800 text-lg leading-relaxed space-y-6">
            {!! $article->content !!}
        </article>

        <div class="mt-12 pt-8 border-t border-gray-200 text-center">
            <a href="{{ route('welcome') }}"
                class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Wróć do listy artykułów
            </a>
        </div>
    </div>
@endsection
