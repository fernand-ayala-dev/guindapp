<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GuindApp</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans bg-slate-50 text-slate-800">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-50 bg-gray-900 backdrop-blur-md border-b border-slate-200">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            {{-- LOGO --}}
            <div class="flex items-center gap-3">

                <div
                    class="w-11 h-11 rounded-2xl bg-red-700 flex items-center justify-center text-white font-bold text-lg">
                    G
                </div>

                <div>
                    <h1 class="font-bold text-lg  text-white">
                        GuindApp
                    </h1>

                    <p class="text-xs text-slate-400">
                        Gestión deportiva
                    </p>
                </div>
            </div>


            {{-- BOTONES --}}
            <div class="flex gap-3">

                @guest
                    <a href="{{ route('login') }}"
                        class="px-5 py-2 rounded-xl border border-slate-300  text-white hover:bg-slate-100 transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="px-5 py-2 rounded-xl bg-red-800 text-white hover:bg-red-900 transition">
                        Empezar
                    </a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2 rounded-xl bg-red-700 text-white hover:bg-red-800 transition">
                        Dashboard
                    </a>
                @endauth

            </div>

        </div>
    </header>

    {{-- HERO --}}
    <section id="inicio" class="py-24">

        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

            {{-- TEXTO --}}
            <div>

                <span class="inline-flex bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Plataforma para clubes deportivos
                </span>

                <h2 class="text-5xl lg:text-7xl font-black mt-8 leading-tight">
                    Gestioná tu
                    <span class="text-red-700">
                        club de rugby
                    </span>
                    de forma profesional
                </h2>

                <p class="mt-8 text-lg text-slate-500 leading-relaxed max-w-xl">
                    Administrá jugadores, torneos, clubes, pagos,
                    entrenamientos y estadísticas desde un único sistema
                    moderno, rápido y simple.
                </p>

                <div class="flex flex-wrap gap-4 mt-10">

                    @guest
                        <a href="{{ route('register') }}"
                            class="bg-red-700 text-white px-8 py-4 rounded-2xl font-semibold hover:bg-red-800 transition">
                            Crear cuenta
                        </a>
                    @endguest

                    <a href="#features"
                        class="border border-slate-300 px-8 py-4 rounded-2xl font-semibold hover:bg-slate-100 transition">
                        Ver funciones
                    </a>

                </div>

            </div>

            {{-- MOCKUP --}}
            <div>

                <div class="bg-white rounded-[40px] p-6 shadow-2xl border border-slate-200">

                    <div class="bg-slate-100 rounded-[30px] p-6">

                        <div class="grid grid-cols-2 gap-4 mb-5">

                            <div class="bg-white rounded-3xl p-5 shadow-sm">

                                <p class="text-slate-400 text-sm">
                                    Clubs
                                </p>

                                <h3 class="text-4xl font-bold mt-2">
                                    42
                                </h3>
                            </div>

                            <div class="bg-white rounded-3xl p-5 shadow-sm">

                                <p class="text-slate-400 text-sm">
                                    Jugadores
                                </p>

                                <h3 class="text-4xl font-bold mt-2">
                                    1.250
                                </h3>
                            </div>

                        </div>

                        <div class="bg-white rounded-3xl p-6 shadow-sm">

                            <div class="flex justify-between items-center mb-5">
                                <h3 class="font-bold text-lg">
                                    Dashboard
                                </h3>

                                <span class="text-sm text-slate-400">
                                    Live stats
                                </span>
                            </div>

                            <div class="space-y-4">

                                <div class="h-4 bg-red-200 rounded-full w-full"></div>
                                <div class="h-4 bg-red-300 rounded-full w-4/5"></div>
                                <div class="h-4 bg-red-400 rounded-full w-2/3"></div>
                                <div class="h-4 bg-red-500 rounded-full w-1/2"></div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- FEATURES --}}
    <section id="features" class="py-24 bg-white border-y border-slate-200">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-16">

                <h3 class="text-5xl font-bold">
                    Todo en un solo lugar
                </h3>

                <p class="text-slate-500 text-lg mt-4">
                    Herramientas pensadas para administrar tu club
                </p>

            </div>

            <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

                <div class="bg-slate-50 rounded-xl p-8">
                    <div class="text-5xl mb-5">🏉</div>

                    <h4 class="font-bold text-xl mb-3">
                        Gestión de clubes
                    </h4>

                    <p class="text-slate-500">
                        Control total de información y administración.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-8">
                    <div class="text-5xl mb-5">👥</div>

                    <h4 class="font-bold text-xl mb-3">
                        Jugadores
                    </h4>

                    <p class="text-slate-500">
                        Administrá planteles y categorías.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-8">
                    <div class="text-5xl mb-5">🏆</div>

                    <h4 class="font-bold text-xl mb-3">
                        Torneos
                    </h4>

                    <p class="text-slate-500">
                        Organizá fixtures y campeonatos.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-8">
                    <div class="text-5xl mb-5">📈</div>

                    <h4 class="font-bold text-xl mb-3">
                        Estadísticas
                    </h4>

                    <p class="text-slate-500">
                        Métricas en tiempo real del club.
                    </p>
                </div>

            </div>

        </div>
    </section>

    {{-- STATS --}}
    <section id="stats" class="py-24">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 text-center">
                    <h4 class="text-5xl font-black text-red-700">
                        100+
                    </h4>

                    <p class="text-slate-500 mt-3">
                        Clubs registrados
                    </p>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 text-center">
                    <h4 class="text-5xl font-black text-red-700">
                        5K+
                    </h4>

                    <p class="text-slate-500 mt-3">
                        Jugadores
                    </p>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 text-center">
                    <h4 class="text-5xl font-black text-red-700">
                        50+
                    </h4>

                    <p class="text-slate-500 mt-3">
                        Torneos
                    </p>
                </div>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 text-center">
                    <h4 class="text-5xl font-black text-red-700">
                        24/7
                    </h4>

                    <p class="text-slate-500 mt-3">
                        Disponible
                    </p>
                </div>

            </div>
        </div>
    </section>


    <section class="pb-24">

        <div class="max-w-5xl mx-auto px-6">

            <div class="bg-red-700 rounded-[40px] p-14 text-center text-white">

                <h3 class="text-5xl font-bold">
                    Empezá hoy mismo
                </h3>

                <p class="mt-4 text-red-100 text-lg">
                    Sumate a GuindApp y profesionalizá la gestión de tu club.
                </p>

                @guest
                    <a href="{{ route('register') }}"
                        class="inline-block mt-8 bg-white text-red-700 px-10 py-4 rounded-2xl font-bold">
                        Quiero GUINDAPP
                    </a>
                @endguest

            </div>
        </div>
    </section>

    <section class="pb-24">
         <div class="max-w-5xl mx-auto px-6">
        <x-form-ui.card>

            <div class="max-w-5xl mx-auto px-6">

            <form wire:submit.prevent="save" class="space-y-6">

                <div class="grid grid-cols-1 gap-6">
                    <div>
                    <x-form-ui.label for="name">nombre</x-form-ui.label>
                    <x-form-ui.input type="text" id="name" model="form.name"/>
                    </div>

                    <div>
                    <x-form-ui.label for="last-name">apellido</x-form-ui.label>
                    <x-form-ui.input type="text" id="last-name" model="form.last-name" />
                    </div>

                    <div>
                    <x-form-ui.label for="club">Nombre del club</x-form-ui.label>
                    <x-form-ui.input type="text" id="club" model="form.club" />
                    </div>

                    <div>
                    <x-form-ui.label for="msg">Mensaje</x-form-ui.label>
                    <textarea id="msg" placeholder="Escriba su consulta"></textarea>
                    </div>

                    <x-form-ui.button type="submit">
                    Enviar
                    </x-form-ui.button>
                </div>
            </form>

        </x-form-ui.card>
         </div>
    </section>

    {{-- FOOTER --}}
    <footer id="contacto" class="bg-white border-t border-slate-200 py-10">

        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between gap-6">

            <div>
                <h4 class="font-bold text-lg">
                    GuindApp
                </h4>

                <p class="text-slate-500 mt-2">
                    Gestión moderna para clubes deportivos.
                </p>
            </div>

            <div class="text-slate-500">
                © {{ date('Y') }} GuindApp — Todos los derechos reservados.
            </div>

        </div>
    </footer>

</body>

</html>
