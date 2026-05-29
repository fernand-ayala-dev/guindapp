<?php

namespace App\Livewire\Clubs;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Livewire\Forms\PostForm;

class Create extends Component
{
    public PostForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash(
            'success',
            'Club creado correctamente'
        );

        return redirect()->route('clubs.index');
    }

    public function render()
    {
        return view('livewire.clubs.create')
        ->layout('layouts.app');
    }
}
