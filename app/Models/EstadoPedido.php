<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoPedido extends Model
{
    // 1. El nombre EXACTO de tu tabla en la base de datos
    protected $table = 'estado_pedido';

    // 2. El nombre de la clave primaria de esa tabla
    protected $primaryKey = 'id_estado_pedido';

    // 3. Apagamos los timestamps si tu tabla no tiene las columnas created_at y updated_at
    public $timestamps = false;

}
