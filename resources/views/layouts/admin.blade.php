<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administratora - BiznesNierejestrowany</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="bg-gray-900 p-4 shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/admin" class="text-white font-bold text-xl tracking-wider">🛡️ Panel Administratora</a>

            <!-- Hamburger (tylko mobile) -->
            <button id="admin-menu-toggle" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Menu desktop -->
            <div class="hidden md:flex space-x-6 items-center">
                <a href="/admin"
                    class="{{ request()->is('admin') ? 'text-yellow-400 font-bold border-b-2 border-yellow-400 pb-1' : 'text-gray-300 hover:text-white transition' }}">
                    Pulpit
                </a>
                <a href="/admin/uzytkownicy"
                    class="{{ request()->is('admin/uzytkownicy*') ? 'text-yellow-400 font-bold border-b-2 border-yellow-400 pb-1' : 'text-gray-300 hover:text-white transition' }}">
                    Użytkownicy
                </a>
                <a href="/admin/ustawienia"
                    class="{{ request()->is('admin/ustawienia*') ? 'text-yellow-400 font-bold border-b-2 border-yellow-400 pb-1' : 'text-gray-300 hover:text-white transition' }}">
                    Ustawienia Systemu
                </a>
                <a href="/admin/articles"
                    class="{{ request()->is('admin/articles*') ? 'text-yellow-400 font-bold border-b-2 border-yellow-400 pb-1' : 'text-gray-300 hover:text-white transition' }}">
                    Artykuły (CMS)
                </a>
                <a href="{{ route('admin.stats') }}"
                    class="{{ request()->is('admin/statystyki*') ? 'text-yellow-400 font-bold border-b-2 border-yellow-400 pb-1' : 'text-gray-300 hover:text-white transition' }}">
                    Statystyki
                </a>
                <a href="{{ route('admin.article-categories.index') }}"
                    class="{{ request()->is('admin/article-categories*') ? 'text-yellow-400 font-bold border-b-2 border-yellow-400 pb-1' : 'text-gray-300 hover:text-white transition' }}">
                    Kategorie
                </a>
            </div>

            <!-- Prawa strona desktop -->
            <div class="hidden md:flex items-center space-x-4">
                <div class="text-gray-300 text-sm">
                    Konto: <span class="font-bold text-yellow-400">{{ Auth::user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="text-red-400 hover:text-red-300 text-sm font-semibold transition border border-red-500 hover:border-red-400 rounded px-3 py-1">
                        Wyloguj
                    </button>
                </form>
            </div>
        </div>

        <!-- Menu mobilne -->
        <div id="admin-mobile-menu" class="hidden md:hidden border-t border-gray-700 mt-4 pt-4 space-y-1">
            <a href="/admin"
                class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->is('admin') ? 'bg-gray-800 text-white font-bold' : '' }}">
                Pulpit
            </a>
            <a href="/admin/uzytkownicy"
                class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->is('admin/uzytkownicy*') ? 'bg-gray-800 text-white font-bold' : '' }}">
                Użytkownicy
            </a>
            <a href="/admin/ustawienia"
                class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->is('admin/ustawienia*') ? 'bg-gray-800 text-white font-bold' : '' }}">
                Ustawienia Systemu
            </a>
            <a href="/admin/articles"
                class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->is('admin/articles*') ? 'bg-gray-800 text-white font-bold' : '' }}">
                Artykuły (CMS)
            </a>
            <a href="{{ route('admin.stats') }}"
                class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->is('admin/statystyki*') ? 'bg-gray-800 text-white font-bold' : '' }}">
                Statystyki
            </a>
            <a href="{{ route('admin.article-categories.index') }}"
                class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-lg transition {{ request()->is('admin/article-categories*') ? 'bg-gray-800 text-white font-bold' : '' }}">
                Kategorie
            </a>
            <div class="border-t border-gray-700 pt-3 mt-2">
                <div class="px-4 py-2 text-sm text-gray-400">{{ Auth::user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-3 text-red-400 hover:bg-gray-800 hover:text-red-300 rounded-lg transition font-bold">
                        Wyloguj
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <script>
        document.getElementById('admin-menu-toggle').addEventListener('click', function() {
            document.getElementById('admin-mobile-menu').classList.toggle('hidden');
        });
    </script>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 mt-6">
        @yield('content')
    </main>

</body>

</html>
