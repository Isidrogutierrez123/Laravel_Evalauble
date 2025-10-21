<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto_IGG extends Model
{
    use HasFactory;

    protected $table = 'productos_IGG';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
    ];
}
