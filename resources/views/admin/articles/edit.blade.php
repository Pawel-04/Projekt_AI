@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.articles.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800">
            &larr; Wróć do listy artykułów
        </a>
    </div>

    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg overflow-hidden border-t-4 border-yellow-400">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Edytuj artykuł</h2>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 mx-6 mt-4 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data"
            class="p-6" id="article-form">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tytuł artykułu</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-yellow-400">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategoria <span
                            class="text-red-500">*</span></label>
                    <select name="article_category_id" required
                        class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-yellow-400">
                        <option value="">-- wybierz kategorię --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('article_category_id', $article->article_category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <p class="text-xs text-orange-500 mt-1">
                            Brak kategorii. <a href="{{ route('admin.article-categories.create') }}" class="underline">Dodaj
                                pierwszą kategorię</a>.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Zdjęcie okładkowe --}}
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Zdjęcie okładkowe</label>

                @if ($article->image_path)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Obecne zdjęcie:</p>
                        <img src="{{ Storage::url($article->image_path) }}" alt="Okładka"
                            class="h-32 object-cover rounded border">
                    </div>
                @endif

                <input type="file" name="image" accept="image/*"
                    class="w-full py-2 px-3 border border-gray-300 rounded focus:ring-2 focus:ring-yellow-400">
                <p class="text-xs text-gray-400 mt-1">Zostaw puste, żeby zachować obecne zdjęcie. Formaty: JPG, PNG, WebP.
                    Maks. 2 MB.</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Treść artykułu</label>
                <textarea name="content" id="content-editor">{!! old('content', $article->content) !!}</textarea>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 px-8 rounded shadow-lg">
                    Zapisz zmiany
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.umd.js"></script>
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.css">
    <script>
        const {
            ClassicEditor,
            Essentials,
            Bold,
            Italic,
            Underline,
            Strikethrough,
            Font,
            Heading,
            Paragraph,
            BlockQuote,
            Link,
            List,
            Alignment,
            Table,
            TableToolbar,
            Image,
            ImageUpload,
            ImageToolbar,
            ImageCaption,
            ImageStyle,
            ImageResize,
            Base64UploadAdapter,
            HorizontalLine,
            Indent,
            IndentBlock,
            Undo
        } = CKEDITOR;

        ClassicEditor.create(document.querySelector('#content-editor'), {
                licenseKey: 'GPL',
                plugins: [
                    Essentials, Bold, Italic, Underline, Strikethrough,
                    Font, Heading, Paragraph, BlockQuote, Link, List, Alignment,
                    Table, TableToolbar, Image, ImageUpload, ImageToolbar,
                    ImageCaption, ImageStyle, ImageResize, Base64UploadAdapter,
                    HorizontalLine, Indent, IndentBlock, Undo
                ],
                toolbar: {
                    items: [
                        'undo', 'redo', '|',
                        'heading', '|',
                        'bold', 'italic', 'underline', 'strikethrough', '|',
                        'fontSize', 'fontColor', '|',
                        'alignment', '|',
                        'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                        'link', 'uploadImage', 'insertTable', 'blockQuote', 'horizontalLine'
                    ]
                },
                heading: {
                    options: [{
                            model: 'paragraph',
                            title: 'Akapit',
                            class: 'ck-heading_paragraph'
                        },
                        {
                            model: 'heading1',
                            view: 'h1',
                            title: 'Nagłówek 1',
                            class: 'ck-heading_heading1'
                        },
                        {
                            model: 'heading2',
                            view: 'h2',
                            title: 'Nagłówek 2',
                            class: 'ck-heading_heading2'
                        },
                        {
                            model: 'heading3',
                            view: 'h3',
                            title: 'Nagłówek 3',
                            class: 'ck-heading_heading3'
                        },
                    ]
                },
                image: {
                    toolbar: ['imageStyle:inline', 'imageStyle:block', '|', 'toggleImageCaption',
                        'imageTextAlternative'
                    ]
                },
                table: {
                    contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                },
                language: 'pl'
            })
            .catch(error => console.error(error));
    </script>
@endsection
