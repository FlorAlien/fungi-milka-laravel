<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla: roles_usuarios
        Schema::create('roles_usuarios', function (Blueprint $table) {
            $table->id('id_rol'); // PK
            $table->string('nombre_rol', 50);
            $table->text('descripcion')->nullable();
        });

        // Tabla: estado_usuario
        Schema::create('estado_usuario', function (Blueprint $table) {
            $table->id('id_estado_usuario'); // PK
            $table->string('nombre_estado_usuario', 50);
        });

        // Tabla: estado_categoria
        Schema::create('estado_categoria', function (Blueprint $table) {
            $table->id('id_estado_categoria'); // PK
            $table->string('nombre_estado_categoria', 50);
        });

        // Tabla: estado_producto
        Schema::create('estado_producto', function (Blueprint $table) {
            $table->id('id_estado_producto'); // PK
            $table->string('nombre_estado', 50);
        });

        // Tabla: estado_pedido
        Schema::create('estado_pedido', function (Blueprint $table) {
            $table->id('id_estado_pedido'); // PK
            $table->string('nombre_estado', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estado_pedido');
        Schema::dropIfExists('estado_producto');
        Schema::dropIfExists('estado_categoria');
        Schema::dropIfExists('estado_usuario');
        Schema::dropIfExists('roles_usuarios');
    }
};
