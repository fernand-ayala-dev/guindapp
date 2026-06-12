<div class="p-6 bg-zinc-900 min-h-screen">

    <div class="flex justify-between items-center mb-4">

        <h1 class="text-2xl font-bold">Clubs</h1>

        <div>
            <x-form-ui.link-button href="{{ route('clubs.create') }}">
                Crear club
            </x-form-ui.link-button>
        </div>
    </div>

    <div>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif


    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($clubs as $club)
            <div class="bg-orange-100 shadow-lg rounded-2xl p-6 border border-gray-100">

                <div class="mb-4">
                    <h2 class="text-xl font-bold text-gray-800">
                        {{ $club->name }}
                    </h2>

                    <p class="text-gray-500 text-sm">
                        Información del club
                    </p>
                </div>

                <div class="space-y-2 text-gray-700">

                    <p><span class="font-semibold">Dirección:</span> {{ $club->address }}</p>
                    <p><span class="font-semibold">Teléfono:</span> {{ $club->phone }}</p>
                    <p><span class="font-semibold">Email:</span> {{ $club->email }}</p>

                </div>

                <div class="flex gap-2 mt-6">

                    <x-form-ui.link-button
                        href="{{ route('clubs.show', $club->id) }}"
                        variant="primary"
                    >
                        Ver
                    </x-form-ui.link-button>

                   <x-form-ui.link-button
                        href="{{ route('clubs.edit', $club->id) }}"
                        variant="secondary"
                    >
                        Editar
                    </x-form-ui.link-button>


                    <x-form-ui.button type="submit" variant="danger" wire:click="confirmDelete({{ $club->id }})" >
                        Eliminar
                    </x-form-ui.button>



                </div>

            </div>
        @endforeach

    </div>

<x-modal-delete
    :show="$openDeleteModal"
    title="Eliminar club"
    :message="'¿Seguro querés eliminar ' . ($clubToDelete?->name ?? '') . '?'"
    confirmAction="delete"
    cancelAction="closeDeleteModal"
/>
</div>
