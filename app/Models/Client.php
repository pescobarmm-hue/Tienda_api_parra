<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    /** @use HasFactory<\Database\Factories\ClientFactory> */
    use HasFactory;

    //Campos que se pueden llenar masivamente
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'city',
        'document_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    //Nombre completo como atributo virtual
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    //Un cliente tiene muchas órdenes
    public function orders(){
        return $this->hasMany(Orders::class);
    }

    // Scope: solo clientes activos
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
