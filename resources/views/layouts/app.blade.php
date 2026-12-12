<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Gestion de stock') | Stock Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen md:flex">

        {{-- Barre latérale --}}
        <aside class="w-full bg-slate-900 text-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col">

            <div class="border-b border-slate-700 px-6 py-6">
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-wide">
                    Stock<span class="text-blue-400">Manager</span>
                </a>
                <p class="mt-1 text-xs text-slate-400">
                    Gestion de stock
                </p>
            </div>

            <nav class="space-y-2 px-4 py-6">

                {{-- Espace gestionnaire --}}
                @if(auth()->user()->isManager())
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Espace gestionnaire
                    </p>

                    {{-- Tableau de bord --}}
                    <a href="{{ route('manager.dashboard') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('manager.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>

                        Tableau de bord
                    </a>

                    {{-- Gestion des magasins --}}
                    <a href="{{ route('manager.stores.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('manager.stores.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M3 21h18"/>
                            <path d="M5 21V7l8-4v18"/>
                            <path d="M19 21V11l-6-4"/>
                            <path d="M9 9v.01"/>
                            <path d="M9 12v.01"/>
                            <path d="M9 15v.01"/>
                            <path d="M9 18v.01"/>
                            <path d="M16 13v.01"/>
                            <path d="M16 16v.01"/>
                            <path d="M16 19v.01"/>
                        </svg>

                        Magasins
                    </a>

                    {{-- Gestion des articles --}}
                    <a href="{{ route('manager.articles.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('manager.articles.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            <path d="m3.3 7 8.7 5 8.7-5"/>
                            <path d="M12 22V12"/>
                        </svg>

                        Articles
                    </a>


                    {{-- Gestion des vendeurs --}}
                    <a href="{{ route('manager.sellers.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('manager.sellers.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>

                        Vendeurs
                    </a>

                    {{-- Gestion des seuils de stock --}}
<a href="{{ route('manager.stock-thresholds.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
   {{ request()->routeIs('manager.stock-thresholds.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="1.8"
         stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <path d="M3 3v18h18"/>
        <path d="m7 14 4-4 4 4 6-7"/>
        <path d="M17 7h4v4"/>
    </svg>

    Seuils de stock
</a>

{{-- Gestion des stocks --}}
<a href="{{ route('manager.stocks.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
   {{ request()->routeIs('manager.stocks.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-5 w-5 shrink-0"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
    </svg>
    <span>Stocks</span>
</a>


{{-- Opérations de stock --}}
<a href="{{ route('manager.operations.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
   {{ request()->routeIs('manager.operations.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="1.8"
         stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <path d="M3 12h18"/>
        <path d="m12 3 9 9-9 9"/>
        <path d="M12 3 3 12l9 9"/>
    </svg>

    Opérations de stock
</a>

                @endif

                {{-- Espace vendeur --}}
                @if(auth()->user()->isSeller())
                    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        Espace vendeur
                    </p>

                    {{-- Tableau de bord --}}
                    <a href="{{ route('seller.dashboard') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('seller.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                        </svg>

                        Tableau de bord
                    </a>

                    {{-- Nouvelle vente --}}
                    <a href="{{ route('seller.sales.create') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('seller.sales.create') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 5v14"/>
                            <path d="M5 12h14"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>

                        Nouvelle vente
                    </a>

                    {{-- Historique des ventes --}}
                    <a href="{{ route('seller.sales.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                       {{ request()->routeIs('seller.sales.index') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M8 6h13"/>
                            <path d="M8 12h13"/>
                            <path d="M8 18h13"/>
                            <path d="M3 6h.01"/>
                            <path d="M3 12h.01"/>
                            <path d="M3 18h.01"/>
                        </svg>

                        Historique des ventes
                    </a>
                @endif

            </nav>

            <div class="mt-auto border-t border-slate-700 p-4">
                <div class="mb-3">
                    <p class="truncate text-sm font-semibold">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-slate-400">
                        {{ auth()->user()->role === 'manager' ? 'Gestionnaire' : 'Vendeur' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-lg px-3 py-2 text-left text-sm text-slate-300 transition hover:bg-red-500/10 hover:text-red-400">
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        {{-- Contenu principal --}}
        <div class="flex min-h-screen flex-1 flex-col md:ml-64">

            <header class="border-b border-slate-200 bg-white px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg font-semibold text-slate-800">
                            @yield('page-title', 'Tableau de bord')
                        </h1>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Gestion et suivi des stocks
                        </p>
                    </div>

                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-medium">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ now()->format('d/m/Y') }}
                        </p>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-6 py-4 text-center text-xs text-slate-500">
                Gestion de stock — {{ date('Y') }}
            </footer>

        </div>
    </div>

</body>
</html>
