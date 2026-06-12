<?php

namespace App\Livewire\Forms;
use App\Models\Club;
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Services\ClubService;

class PostForm extends Form
{
    //#[Validate('required|min:3|max:100')]
    public $name = '';

    //#[Validate('required|min:5|max:255')]
    public $address = '';

    //#[Validate('required|min:8|max:30')]
    public $phone = '';

    //#[Validate('required|email')]
    public $email = '';

    //#[Validate('nullable|max:255')]
    public $shield = '';

    public ?Club $club = null;

    public function setClub(Club $club) {

        $this->club = $club;
        $this->name = $club->name;
        $this->address = $club->address;
        $this->phone = $club->phone;
        $this->email = trim($club->email);
        $this->shield = $club->shield;
    }

    public function messages() {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'address.required' => 'La dirección es obligatoria.',
            'phone.required' => 'El teléfono es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'Debe ingresar un email válido.',
            'email.unique' => 'Ese email ya existe.',
        ];
    }

    public function store() {

        $this->validate([
            'name' => 'required|min:3|max:100',
            'address' => 'required|min:5|max:255',
            'phone' => 'required|min:8|max:30',
            'email' => 'required|email|unique:clubs,email',
            'shield' => 'nullable|max:255',
        ]);

        $club = Club::create(
        $this->only(['name','address','phone','email','shield']));

        $service = app(ClubService::class);
        $service->create($club);

    }

    public function update() {

        $this->validate([
            'name' => 'required|min:3|max:100',
            'address' => 'required|min:5|max:255',
            'phone' => 'required|min:8|max:30',
            'shield' => 'nullable|max:255',
        ]);

        $this->club->update(
        $this->only(['name', 'address', 'phone', 'email', 'shield']));
    }
}
