<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Ajoute ceci pour permettre l'insertion en masse
    protected $fillable = [
        'name',
        'description',
        'image',
    ];
}
