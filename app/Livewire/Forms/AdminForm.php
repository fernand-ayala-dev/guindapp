<?php

namespace App\Livewire\Forms;

use App\Models\Club;
use Livewire\Component;
use App\Models\Role;
use Livewire\Form;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminForm extends Form
{
    public string $name = '';
    public string $surname = '';
    public string $email = '';
    public string $password = '';

    public function store(Club $club) {
        $this->validate([
            'name' => 'required|min:2',
            'surname' => 'required|min:2',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $exists = $club->users()
            ->whereHas('roles', function ($query) {
            $query->where('name', 'Administrador');
            })
            ->exists();

            if ($exists) {
                return false;
            }

        $user = $club->users()->create([
            'name' => $this->name,
            'surname' => $this->surname,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'active' => true,
        ]);

        $role = Role::where('name', 'Administrador')->first();

        $user->roles()->attach($role->id);

        return true;
    }

    public ?User $user = null;

    public function setUser(User $user) {

        $this->user = $user;
        $this->name = $user->name;
        $this->surname = $user->surname;
        $this->email = $user->email;
    }

    public function update() {
        $this->validate([
            'name' => 'required|min:2',
            'surname' => 'required|min:2',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
        ]);

        $this->user->update([
            'name' => $this->name,
            'surname' => $this->surname,
            'email' => $this->email,
        ]);
    }

}
