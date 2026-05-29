<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Index extends Component
{
    public bool $openDeleteModal = false;

    //guardo el club seleccionado para eliminar
    public ?Club $clubToDelete = null;

    public function confirmDelete(Club $club)
    {
        $this->clubToDelete = $club;
        $this->openDeleteModal = true;
    }
     public function closeDeleteModal()
    {
        $this->reset([
            'openDeleteModal',
            'clubToDelete',
        ]);
    }
    public function delete()
    {
        //si existe club lo elimino
        $this->clubToDelete?->delete();

        $this->reset([
            'clubToDelete',
            'openDeleteModal',
        ]);

        session()->flash(
            'success',
            'Club eliminado correctamente'
        );
    }
    public function render()
    {
        return view('livewire.clubs.index', [
            'clubs' => Club::all(),
        ])->layout('layouts.app');
    }
}
