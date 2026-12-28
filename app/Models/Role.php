<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public const ADMIN = 'admin';
    public const DONOR = 'donor';
    public const NGO = 'ngo';
    public const VOLUNTEER = 'volunteer';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
