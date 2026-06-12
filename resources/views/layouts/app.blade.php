<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Guindapp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="bg-zinc-900 text-yellow-50">
    <header class="sticky top-0 z-50 bg-zinc-950 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-orange-100 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('storage/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                </div>

                <div>
                    <h1 class="font-bold text-lg text-white">
                        GUINDAPP
                    </h1>

                    <p class="text-xs text-slate-400">
                        Gestión deportiva
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                @guest
                    <a href="{{ route('login') }}"
                        class="px-5 py-2 rounded-xl border border-slate-300 text-white hover:bg-slate-100 hover:text-black transition">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2 rounded-xl bg-red-700 text-white hover:bg-red-800 transition">
                        {{ auth()->user()->name }}
                    </a>
                @endauth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="w-full flex items-center gap-2 p-2 rounded hover:bg-gray-700">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Cerrar sesión
                    </button>
                </form>
            </div>

        </div>
    </header>

    <div class="flex min-h-screen">

        <aside class="w-64 bg-red-950 text-white flex flex-col">

            <div class="p-4 text-xl font-bold border-b border-gray-200">
                {{ auth()->user()->name }}
            </div>


            <nav class="flex-1 p-3 space-y-2">


                {{-- TODOS --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 p-2 rounded hover:bg-gray-700">
                    Dashboard
                </a>

                {{-- ADMIN --}}
                @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('superadmin'))
                    <a href="{{ route('admin.clubs.index') }}"
                        class="flex items-center gap-2 p-2 rounded hover:bg-gray-700">
                        Clubes
                    </a>


                    <a href="{{ route('admin.users.index') }}"
                        class="flex items-center gap-2 p-2 rounded hover:bg-gray-700">
                        Usuarios
                    </a>
                @endif

                {{-- SUPERADMIN ONLY --}}
                @if (auth()->user()->hasRole('superadmin'))
                    <a href="{{ route('superadmin.dashboard') }}"
                        class="flex items-center gap-2 p-2 rounded hover:bg-gray-700">
                        Super Admin
                    </a>

                    <a href="{{ route('superadmin.clubs.manage') }}"
                        class="flex items-center gap-2 p-2 rounded hover:bg-gray-700">
                        Gestión global
                    </a>
                @endif

            </nav>

            <div class="p-3 border-t border-gray-700 text-sm">
                {{ auth()->user()->name }}
            </div>

        </aside>

        {{-- CONTENT --}}
        <main class="flex-1 p-6 overflow-y-auto">

            {{ $slot }}

        </main>

    </div>

    @livewireScripts
</body>

</html>
