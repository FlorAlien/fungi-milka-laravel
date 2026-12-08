<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
protected $fillable = [
    'name',
    'name_complete',
    'direccion',
    'telefono',
    'email',
    'password',
    'id_rol',
    'id_estado_usuario',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relación: Un usuario pertenece a un Rol
     */
    public function rol()
    {
        // El segundo parámetro es la FK en tu tabla users, el tercero es la PK en la tabla de roles
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function hasRole(string $roleName): bool
    {
        // Compara el nombre del rol del usuario con el que le pidas
        return $this->rol && $this->rol->nombre_rol === $roleName;
    }
    /**
     * Relación: Un usuario pertenece a un Estado
     */
    public function estado()
    {
       return $this->belongsTo(EstadoUsuario::class, 'id_estado_usuario', 'id_estado_usuario');
    }


    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_usuario', 'id');
    }
}
