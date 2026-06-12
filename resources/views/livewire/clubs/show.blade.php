

<div class="max-w-5xl mx-auto p-6">
<div class="mb-5">
    <a href="{{ route('clubs.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                        Volver
                    </a>
</div>
    @php
        $admin = $club->admin()->first();
    @endphp

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 p-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 p-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">


        <div class="bg-amber-50 shadow-xl rounded-2xl overflow-hidden">

            <div class="bg-red-900 text-white p-4">
                <h1 class="text-2xl font-bold">
                    {{ $club->name }}
                </h1>
                <p class="text-sm text-blue-100">
                    Información del Club
                </p>
            </div>

            <div class="p-6">

                <div class="flex justify-center mb-6">
                    <img src="{{ asset('storage/' . $club->shield) }}" alt="{{ $club->name }}"
                        class="w-32 h-32 object-contain">
                </div>

                <div class="space-y-3  text-neutral-800">

                    <div>
                        <span class="font-semibold">📍 Dirección:</span>
                        {{ $club->address }}
                    </div>

                    <div>
                        <span class="font-semibold">📞 Teléfono:</span>
                        {{ $club->phone }}
                    </div>

                    <div>
                        <span class="font-semibold">✉️ Email:</span>
                        {{ $club->email }}
                    </div>

                </div>

                <div class="flex gap-2 mt-6 ">

                    <a href="{{ route('clubs.edit', $club) }}"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                        Editar Club
                    </a>



                </div>

            </div>

        </div>


        <div class="bg-amber-50 shadow-xl rounded-2xl overflow-hidden">

            <div class="bg-red-950 text-white p-4">
                <h2 class="text-2xl font-bold">
                    Administrador
                </h2>
                <p class="text-sm text-indigo-100">
                    Responsable del club
                </p>
            </div>

            <div class="p-6  text-neutral-800">

                @if ($admin)

                    <div class="space-y-4">

                        <div>
                            <span class="font-semibold ">
                                <i class="fa-solid fa-user mr-2  bg-red-950 p-1.5 rounded-sm text-amber-50 "></i>
                                Nombre:
                            </span>
                            {{ $admin->name }}
                        </div>

                        <div>
                            <span class="font-semibold">
                                <i class="fa-solid fa-user mr-2  bg-red-950 p-1.5 rounded-sm text-amber-50"></i>
                                Apellido:
                            </span>
                            {{ $admin->name }}
                        </div>

                        <div>
                            <span class="font-semibold">
                                <i class="fa-solid fa-envelope mr-2 bg-red-950 p-1.5 rounded-sm text-amber-50"></i>
                                Email:
                            </span>
                            {{ $admin->email }}
                        </div>

                        <div>
                            <span class="font-semibold">Estado:</span>

                            @if ($admin->active)
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Activo
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Inactivo
                                </span>
                            @endif
                        </div>

                    </div>

                    <div class="mt-6">
                        <a href="{{ route('admin.edit', $admin) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                            Editar Administrador
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">

                        <p class="text-gray-500 mb-4">
                            No hay administrador asignado
                        </p>

                        <x-form-ui.link-button href="{{ route('clubs.admin.create', $club) }}">
                            Crear Administrador
                        </x-form-ui.link-button>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>
