<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiznesNierejestrowany</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans text-gray-900">

    <nav class="bg-white p-4 shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/"
                class="text-indigo-600 font-extrabold text-lg tracking-tight shrink-0">BiznesNierejestrowany</a>

            <!-- Desktop -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="/logowanie" class="text-gray-600 hover:text-indigo-600 font-medium text-sm transition">Zaloguj
                    się</a>
                <a href="/rejestracja"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-full shadow transition text-sm">Zacznij
                    za darmo</a>
            </div>

            <!-- Mobile hamburger -->
            <button id="pub-menu-toggle" class="sm:hidden text-gray-700 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <div id="pub-mobile-menu" class="hidden sm:hidden mt-3 flex-col space-y-2 border-t border-gray-100 pt-3">
            <a href="/logowanie" class="block px-3 py-2 text-gray-700 font-medium hover:bg-gray-50 rounded text-center">Zaloguj
                się</a>
            <a href="/rejestracja"
                class="block px-3 py-2 bg-indigo-600 text-white font-bold rounded text-center">Zacznij za darmo</a>
        </div>
    </nav>

    <script>
        document.getElementById('pub-menu-toggle').addEventListener('click', function() {
            document.getElementById('pub-mobile-menu').classList.toggle('hidden');
        });
    </script>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-400 py-8 text-center mt-12">
        <p>&copy; 2026 BiznesNierejestrowany.</p>
    </footer>

</body>

</html>
