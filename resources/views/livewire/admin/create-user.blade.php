<div>
    <div class="max-w-md mx-auto bg-gray-900 p-6 text-white rounded">

        @if (session()->has('success'))
            <div class="bg-green-600 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="max-w-4xl mx-auto py-10 px-4">

            <h1 class="text-2xl font-bold mb-6">Crear usuario</h1>

            @include('livewire.forms.user-form', [
                'buttonText' => 'Crear Usuario',
            ])

        </div>
    </div>
</div>
