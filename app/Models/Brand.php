<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
     protected $fillable = [
        'name',
    ];

    // Relationship to Users
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relationship to Styles
    public function styles()
    {
        return $this->hasMany(Style::class);
    }
}
