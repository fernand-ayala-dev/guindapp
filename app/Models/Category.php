<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'club_id',
        'division_id',
        'name',
        'year_since',
        'year_until',
        'order',
        'active',
    ];

    // Categoria pertenece a un club
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    // Categoria pertenece a una division
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
