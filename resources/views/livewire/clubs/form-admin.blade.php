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

         <x-form-ui.button type="submit">
             Guardar
         </x-form-ui.button>
         <a href="{{ route('clubs.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg">
                        Volver
                    </a>

     </form>
 </x-form-ui.card>
