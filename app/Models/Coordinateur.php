<?php

namespace App\Models;

class Coordinateur extends User
{
    protected $table = 'users';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->role = 'cosordinateur';
    }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(Classe::class, 'classe_user', 'user_id', 'classe_id');
    }
}
