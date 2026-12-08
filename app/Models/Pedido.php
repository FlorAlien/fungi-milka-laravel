<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Pedido extends Model
{
use HasFactory;

    // 1. Le indicamos el nombre exacto de la tabla
    protected $table = 'pedidos';

    // 2. Le indicamos tu clave primaria personalizada
    protected $primaryKey = 'id_pedido';

    // 3. Desactivamos los timestamps automáticos (porque usás fecha_pedido)
    public $timestamps = false;

    // LA CORRECCIÓN CRÍTICA: Habilitamos las columnas para recibir datos
    protected $fillable = [
        'id_usuario',
        'fecha_pedido',
        'precio_total',
        'id_estado_pedido'
    ];
    // Relación inversa: El pedido pertenece a un usuario
public function usuario()
    {
        // El 2do parámetro es la Clave Foránea en tu tabla pedidos (ej: 'id_usuario')
        // El 3er parámetro es la Clave Primaria en tu tabla users (ej: 'id')
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    // Relación Muchos a Muchos: El pedido tiene muchos productos a través del pivote
public function productos()
{
return $this->belongsToMany(Producto::class, 'detalle_pedido', 'id_pedido', 'id_producto')
                    ->withPivot('cantidadComprada', 'precio_unitario');
}

public function estado()
    {
        return $this->belongsTo(EstadoPedido::class, 'id_estado_pedido', 'id_estado_pedido');
    }
}
