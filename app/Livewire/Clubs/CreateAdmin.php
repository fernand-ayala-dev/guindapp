<?php

namespace App\Livewire\Clubs;
use App\Models\Club;
use App\Models\Role;
use App\Models\User;
use App\Livewire\Forms\AdminForm;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Hash;


class CreateAdmin extends Component
{
    public Club $club;

    public AdminForm $form;

    public function mount(Club $club) {
        $this->club = $club;
    }

    public function save() {
        $message = $this->form->store($this->club)
            ? ['success', 'Administrador creado correctamente.']
            : ['error', 'Este club ya tiene administrador.'];

        session()->flash($message[0], $message[1]);

        return redirect()->route('clubs.show',$this->club);
    }


    public function render() {
        return view('livewire.clubs.create-admin'
            )->layout('layouts.app');
        }
}
