<div class="max-w-2xl mx-auto p-6">


    <h1 class="text-2xl font-bold mb-6">
        Crear Administrador
    </h1>

    <p class="mb-6">
        Club: {{ $club->name }}
    </p>

    @include('livewire.clubs.form-admin', [
        'buttonText' => 'Crear club'
    ])
</div>
