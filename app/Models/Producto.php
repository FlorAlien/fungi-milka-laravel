<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
class Producto extends Model

{
    //
    use HasFactory;

protected $table = 'productos';
protected $primaryKey = 'id_producto';
protected $fillable = [
    'nombre_producto',
    'descripcion_texto',
    'edicion',
    'stock',
    'precio',
    'id_categoria',
    'id_estado_producto',
    'destacado'
];

    // 1 Producto tiene Muchas Imágenes
public function imagenes(): HasMany
{
    // El segundo parámetro es la columna en la tabla 'imagenes'
    //DEntro de la tabla de imagenes esta la clave foranea producto_id que hace referencia a la clave primaria id_producto de la tabla productos
    return $this->hasMany(Imagen::class, 'producto_id', 'id_producto');
}
//1 Producto pertenece a una Categoría/s
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
        //  return $this->belongsTo(Categoria::class, 'categorias', 'id_categoria');
    }
public function pedidos(): BelongsToMany
{
    return $this->belongsToMany(Pedido::class, 'detalle_pedido', 'id_producto', 'id_pedido')
                ->withPivot('cantidadComprada', 'precio_unitario');
}

}
