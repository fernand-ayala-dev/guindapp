<?php

namespace App\Livewire\Clubs;

use App\Models\User;
use Livewire\Component;
use App\Livewire\Forms\AdminForm;

class EditAdmin extends Component
{
    public User $user;

    public AdminForm $form;

    public function mount(User $user){

        $this->user = $user;
        $this->form->setUser($user);
    }

    public function save() {

        $this->form->update();

        session()->flash('success','Administrador actualizado correctamente.');

        return redirect()->route('clubs.show',$this->user->club);
    }

    public function render() {
        return view('livewire.clubs.edit-admin')
            ->layout('layouts.app');
    }
}
