<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'product_id',
        'quantity',
        'unit_price',
        'total',
        'status',
        'notes',
    ];

    protected $casts = [
        'quantity'   => 'integer',
        'unit_price' => 'decimal:2',
        'total'      => 'decimal:2',
    ];

    // Una orden pertenece a un cliente
    public function client(){
        return $this->belongsTo(Client::class);
    }

    // Una orden pertenece a un producto
    public function product() {
    return $this->belongsTo(Product::class, 'product_id');
}

    // Scope: filtrar por estado
    public function scopeByStatus($query, string $status){
        return $query->where('status', $status);
    }
}
