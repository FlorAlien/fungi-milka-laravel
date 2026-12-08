<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles_usuarios';

    // Le aclaramos cuál es su clave primaria
    protected $primaryKey = 'id_rol';

    // Desactivamos los timestamps si esta tabla no los usa
    public $timestamps = false;

    protected $fillable = ['nombre_rol'];
    // Un rol tiene muchos usuarios
    public function usuarios()
    {
        return $this->hasMany(User::class, 'id_rol');
    }
}
