<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

protected $table = 'categoria_productos';
protected $primaryKey = 'id_categoria';
public $timestamps = false;
protected $fillable = [
        'nombre_categoria', // Nombre exacto de tu columna en la captura
        'id_estado_categoria', // 1 = Activo, 2 = Pausado
    ];

    // RELACIÓN INVERSA: Una Categoría tiene Muchos Productos
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'id_categoria');
    }
}
