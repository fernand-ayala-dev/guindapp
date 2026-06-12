<?php

namespace App\Livewire\Admin;
use App\Models\Admin;
use Livewire\Component;
use Livewire\Attributes\Layout;

class Dashboard extends Component
{
    public function render() {

        return view('livewire.admin.dashboard', [
            'club' => auth()->user()->club,
            ])->layout('layouts.app');
    }
}
