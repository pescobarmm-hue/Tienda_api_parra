<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'name',
        'description',
        'slug',
        'is_active',

    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    //Una categoria tiene muchos productos
    public function products(){

        return $this->hasMany(Product::class);

    }

    // Scope: solo categorías activas
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}
