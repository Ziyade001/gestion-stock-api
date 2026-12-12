<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Authentification') | Stock Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">

            <div class="mb-8 text-center">
                <a href="{{ route('login') }}" class="text-3xl font-bold tracking-wide text-slate-900">
                    Stock<span class="text-blue-600">Manager</span>
                </a>
                <p class="mt-2 text-sm text-slate-500">
                    Application de gestion de stock
                </p>
            </div>

            @yield('content')

            <p class="mt-8 text-center text-xs text-slate-400">
                Gestion de stock &copy; {{ date('Y') }}
            </p>
        </div>
    </main>

</body>
</html>