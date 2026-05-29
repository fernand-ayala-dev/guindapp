<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use Livewire\Component;
use App\Livewire\Forms\PostForm;

class Edit extends Component
{
    public PostForm $form;

    public function mount(Club $club)
    {
        $this->form->setClub($club);
    }

    public function save()
    {
        $this->form->update();

        session()->flash(
            'success',
            'Club actualizado correctamente'
        );

        return redirect()->route('clubs.index');
    }

    public function render()
    {
        return view('livewire.clubs.edit')
        ->layout('layouts.app');
    }
}
