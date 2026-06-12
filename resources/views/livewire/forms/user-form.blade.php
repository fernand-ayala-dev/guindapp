 <x-form-ui.card>
     <form wire:submit.prevent="save" class="space-y-6">

         <div class="mb-4">
             <x-form-ui.label for="name">
                 Nombre
             </x-form-ui.label>
             <x-form-ui.input id="name" model="form.name" />
         </div>

         <div class="mb-4">
             <x-form-ui.label for="surname">
                 Apellido
             </x-form-ui.label>
             <x-form-ui.input id="surname" model="form.surname" />
         </div>

         <div class="mb-4">
             <x-form-ui.label for="email">
                 Email
             </x-form-ui.label>
             <x-form-ui.input id="email" model="form.email" />
         </div>

         <div class="mb-4">
             <x-form-ui.label for="password">
                 Contraseña
             </x-form-ui.label>
             <x-form-ui.input id="password" model="form.password" />
         </div>

         <div class="mb-4">
             <x-form-ui.label for="birth_date">
                 Fecha de nacimiento
             </x-form-ui.label>
             <x-form-ui.input id="birth_date" type="date" model="form.birth_date"/>
         </div>

          <div class="mb-4">
             <x-form-ui.label for="dni">
                 DNI
             </x-form-ui.label>
             <x-form-ui.input id="dni" model="form.dni" />
         </div>

          <div class="mb-4">
             <x-form-ui.label for="phone">
                 Telefono / celular
             </x-form-ui.label>
             <x-form-ui.input id="phone" model="form.phone" />
         </div>

          <div class="mb-4">
             <x-form-ui.label for="address">
                 Direccion
             </x-form-ui.label>
             <x-form-ui.input id="address" model="form.address" />
         </div>

         <x-form-ui.button type="submit">
             Guardar
         </x-form-ui.button>

         <a href="{{ route('admin.dashboard') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                        Cancelar
                    </a>

     </form>
 </x-form-ui.card>
