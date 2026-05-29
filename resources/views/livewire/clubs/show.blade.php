<div class="max-w-3xl mx-auto p-6">

    <div class="bg-gray-600 rounded-lg shadow p-6">

        <h1 class="text-2xl font-bold mb-6">
            {{ $club->name }}
        </h1>

        <div class="space-y-4">

            <div>
                <strong>Dirección:</strong>
                {{ $club->address }}
            </div>

            <div>
                <strong>Teléfono:</strong>
                {{ $club->phone }}
            </div>

            <div>
                <strong>Email:</strong>
                {{ $club->email }}
            </div>

            <div>
                <strong>Escudo:</strong>
                {{ $club->shield }}
            </div>

        </div>

        <div class="mt-6 flex gap-2">

            <a
                href="{{ route('clubs.edit', $club) }}"
                class="bg-yellow-600 text-white px-4 py-2 rounded"
            >
                Editar
            </a>

            <a
                href="{{ route('clubs.index') }}"
                class="bg-gray-200 text-gray-700 px-4 py-2 rounded"
            >
                Volver
            </a>

        </div>

    </div>

</div>
