<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mini-CRM') - crud.test</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
</head>
<body class="bg-slate-100 text-slate-800 dark:bg-slate-950 dark:text-slate-100 min-h-screen transition-colors duration-200">
    <nav class="bg-slate-900 dark:bg-slate-900 border-b border-slate-800 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            <a href="{{ route('agenda.index') }}" class="font-bold text-lg tracking-tight shrink-0">
                Mini-CRM <span class="text-sky-400 text-sm font-normal">crud.test</span>
            </a>

            <div class="flex items-center gap-3 sm:gap-4 text-sm">
                <div class="flex items-center gap-3 sm:gap-4 text-sm">
                    <a href="{{ route('agenda.index') }}" class="hover:text-sky-300">Panel Principal</a>
                    <a href="{{ route('agenda.index') }}#hoy-seccion" class="hover:text-sky-300">Hoy</a>
                    <a href="{{ route('clientes.index') }}" class="hover:text-sky-300">Clientes</a>

                {{-- Botón Modo Claro / Oscuro (Luna / Sol) --}}
                <button
                    type="button"
                    id="theme-toggle"
                    aria-label="Cambiar tema"
                    title="Cambiar entre modo claro y oscuro"
                    class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-amber-300 dark:text-sky-300 transition"
                >
                    {{-- Ícono Luna (se muestra en modo claro para pasar a oscuro) --}}
                    <svg id="icon-moon" class="w-4 h-4 dark:hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>

                    {{-- Ícono Sol (se muestra en modo oscuro para pasar a claro) --}}
                    <svg id="icon-sun" class="w-4 h-4 hidden dark:block" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <a href="{{ route('clientes.create') }}" class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1.5 rounded font-medium shrink-0">
                    + Nuevo cliente
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 dark:bg-emerald-950 border border-emerald-300 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        document.getElementById('theme-toggle')?.addEventListener('click', function () {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    </script>
</body>
</html>
