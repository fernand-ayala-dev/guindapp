<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        $user = User::create([
            'club_id' => null,
            'category_id' => null,
            'name' => 'Administrador',
            'surname' => 'Sistema',
            'email' => 'admin@guindapp.com',
            'password' => Hash::make('Admin1234'),
            'birth_date' => '1990-01-01',
            'dni' => '00000000',
            'phone' => '0000000000',
            'address' => 'Sistema',
            'active' => true,
        ]);


        $role = Role::where('name', 'Super Admin')->first();

        $user->roles()->attach($role->id);
    }
}
