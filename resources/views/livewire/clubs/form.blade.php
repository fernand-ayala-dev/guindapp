
 <x-form-ui.card>
    <form wire:submit.prevent="save" class="space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <x-form-ui.label for="name">
                    Nombre
                </x-form-ui.label>
                <x-form-ui.input id="name" model="form.name" />
            </div>

            <div>
                <x-form-ui.label for="address">
                    Direccion
                </x-form-ui.label>
                <x-form-ui.input id="address" model="form.address" />
            </div>

            <div>
                <x-form-ui.label for="phone">
                    Teléfono
                </x-form-ui.label>
                <x-form-ui.input id="phone" model="form.phone" />
            </div>

            <div>
                <x-form-ui.label for="email">
                    Email
                </x-form-ui.label>
                <x-form-ui.input id="email" model="form.email" />
            </div>

            <div>
                <x-form-ui.label for="shield">
                    Nombre de IMG
                </x-form-ui.label>
                <x-form-ui.input id="shield" model="form.shield" />
            </div>

            <x-form-ui.button type="submit">
                Guardar
            </x-form-ui.button>

        </div>

    </form>

 </x-form-ui.card>

