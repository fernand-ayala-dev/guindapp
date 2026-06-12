<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'shield',
    ];

    public function divisiones(): HasMany
    {
        return $this->hasMany(Division::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function admin()
    {
        return $this->users()
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Administrador');
            });
    }
}
