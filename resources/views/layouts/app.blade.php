<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiznesNierejestrowany.pl - Twój Asystent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="bg-indigo-600 p-4 shadow-md print:hidden">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-white font-bold text-xl tracking-wider">BiznesNierejestrowany</a>

            <!-- Hamburger (tylko mobile) -->
            <button id="menu-toggle" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Menu desktop -->
            <div id="main-menu" class="hidden md:flex space-x-6">
                <a href="/pulpit"
                    class="transition font-medium pb-1 {{ request()->is('pulpit') ? 'text-white border-b-2 border-white' : 'text-indigo-100 hover:text-white border-b-2 border-transparent' }}">
                    Pulpit
                </a>
                <a href="/przychody"
                    class="transition font-medium pb-1 {{ request()->is('przychody*') ? 'text-white border-b-2 border-white' : 'text-indigo-100 hover:text-white border-b-2 border-transparent' }}">
                    Przychody
                </a>
                <a href="/koszty"
                    class="transition font-medium pb-1 {{ request()->is('koszty*') ? 'text-white border-b-2 border-white' : 'text-indigo-100 hover:text-white border-b-2 border-transparent' }}">
                    Koszty
                </a>
                <a href="/kontrahenci"
                    class="transition font-medium pb-1 {{ request()->is('kontrahenci*') ? 'text-white border-b-2 border-white' : 'text-indigo-100 hover:text-white border-b-2 border-transparent' }}">
                    Kontrahenci
                </a>
                <a href="{{ route('categories.index') }}"
                    class="transition font-medium pb-1 {{ request()->is('kategorie*') ? 'text-white border-b-2 border-white' : 'text-indigo-100 hover:text-white border-b-2 border-transparent' }}">
                    Kategorie
                </a>
                <a href="/ewidencja"
                    class="transition font-medium pb-1 {{ request()->is('ewidencja*') ? 'text-white border-b-2 border-white' : 'text-indigo-100 hover:text-white border-b-2 border-transparent' }}">
                    Ewidencja (PDF)
                </a>
            </div>

            <!-- Prawa strona: user info -->
            <div class="hidden md:flex items-center space-x-4">
                <div class="text-white text-sm">
                    Zalogowany jako: <span class="font-bold">{{ Auth::user()->name }}</span>
                </div>
                <a href="/ustawienia" class="text-indigo-200 hover:text-white text-sm transition">Ustawienia</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-indigo-200 hover:text-red-300 font-bold text-sm transition">
                        Wyloguj
                    </button>
                </form>
            </div>
        </div>

        <!-- Menu mobilne -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-indigo-500 mt-4 pt-4 space-y-1">
            <a href="/pulpit"
                class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition {{ request()->is('pulpit') ? 'bg-indigo-700 font-bold' : '' }}">Pulpit</a>
            <a href="/przychody"
                class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition {{ request()->is('przychody*') ? 'bg-indigo-700 font-bold' : '' }}">Przychody</a>
            <a href="/koszty"
                class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition {{ request()->is('koszty*') ? 'bg-indigo-700 font-bold' : '' }}">Koszty</a>
            <a href="/kontrahenci"
                class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition {{ request()->is('kontrahenci*') ? 'bg-indigo-700 font-bold' : '' }}">Kontrahenci</a>
            <a href="{{ route('categories.index') }}"
                class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition {{ request()->is('kategorie*') ? 'bg-indigo-700 font-bold' : '' }}">Kategorie</a>
            <a href="/ewidencja"
                class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition {{ request()->is('ewidencja*') ? 'bg-indigo-700 font-bold' : '' }}">Ewidencja
                (PDF)</a>
            <div class="border-t border-indigo-500 pt-3 mt-2">
                <div class="px-4 py-2 text-sm text-indigo-200">{{ Auth::user()->name }}</div>
                <a href="/ustawienia"
                    class="flex items-center px-4 py-3 text-indigo-100 hover:bg-indigo-700 rounded-lg transition">Ustawienia</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-3 text-red-300 hover:bg-indigo-700 hover:text-red-200 rounded-lg transition font-bold">
                        Wyloguj się
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8 mt-6">
        @yield('content')
    </main>

</body>

</html>
