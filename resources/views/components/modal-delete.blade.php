@if ($show)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

        <div class="bg-gray-600 rounded-lg p-6 w-full max-w-md">

            <h2 class="text-xl font-semibold mb-4">
                {{ $title }}
            </h2>

            <p class="mb-6">
                {{ $message }}
            </p>

            <div class="flex justify-end gap-2">

                <button
                    wire:click="{{ $cancelAction }}"
                    class="px-4 py-2 rounded bg-gray-500 text-white"
                >
                    Cancelar
                </button>

                <button
                    wire:click="{{ $confirmAction }}"
                    class="px-4 py-2 rounded bg-red-600 text-white"
                >
                    Confirmar
                </button>

            </div>

        </div>

    </div>
@endif
