<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    /** @use HasFactory<\Database\Factories\TagFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'name';
    }

    public function jobs(): BelongsToMany
    {
        return $this->belongsToMany(Job::class);
    }

}
