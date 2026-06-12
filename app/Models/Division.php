<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Division extends Model
{
    protected $table = 'divisiones';

    protected $fillable = [
        'club_id',
        'name'
    ];


    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }
}
