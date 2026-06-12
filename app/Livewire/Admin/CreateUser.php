<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Club;
use App\Livewire\Forms\UserForm;


class CreateUser extends Component
{
    public UserForm $form;
      public Club $club;

    public function mount(Club $club)
    {
        $this->club = $club;
    }



    public function save() {


        $this->form->store($this->club);
        $this->form->resetForm();

        session()->flash('success', 'Usuario creado correctamente');

        return redirect()->route('admin.dashboard',$this->club);
    }

    public function render() {

        return view('livewire.admin.create-user')
        ->layout('layouts.app');
    }
}
