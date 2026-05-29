<?php

namespace App\Livewire\Clubs;

use App\Models\Club;
use Livewire\Component;

class Show extends Component
{
    public Club $club;

    public function mount(Club $club)
    {
        $this->club = $club;
    }

    public function render()
    {
        return view('livewire.clubs.show')
        ->layout('layouts.app');
    }
}
