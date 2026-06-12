<?php

namespace App\Livewire\Forms;
use App\Models\Club;
use Livewire\Form;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Services\ClubService;
use Carbon\Carbon;

class UserForm extends Form
{
    public string $name = '';
    public string $surname = '';
    public string $email = '';
    public string $password = '';
    public string $birth_date = '';
    public string $dni = '';
    public string $phone = '';
    public string $address = '';
    public ?int $category_id = null;
    public bool $active = true;



    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'dni' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            //'category_id' => 'required|exists:categories,id',
            'active' => 'boolean',
        ];
    }

     protected function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'surname.required' => 'El apellido es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'Debe ingresar un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'birth_date.date' => 'La fecha no es válida.',
            'birth_date.before_or_equal' => 'La fecha no puede ser futura.',

        ];
    }

    public function store(Club $club): User {

        $this->validate();
        $category = $this->resolveCategory($club->id, $this->birth_date);

        return User::create([
            'name' => $this->name,
            'surname' => $this->surname,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'club_id' => $club->id,
            'category_id' => $category?->id,
            'birth_date' => $this->birth_date,
            'dni' => $this->dni,
            'phone' => $this->phone,
            'address' => $this->address,
            'active' => $this->active,
        ]);

        $service = app(ClubService::class);
        $service->create($club);
    }

   public function resolveCategory(int $clubId, string $birthDate): ?Category {

        $age = Carbon::parse($birthDate)->age;

        return Category::where('club_id', $clubId)
            ->where('min_age', '<=', $age)
            ->where('max_age', '>=', $age)
            ->first();
    }

    public function resetForm(): void {
        $this->reset();
    }
}
