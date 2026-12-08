<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->unsignedBigInteger('id_usuario'); // Conectado a users->id
            $table->dateTime('fecha_pedido');
            $table->decimal('precio_total', 20, 2);
            $table->unsignedBigInteger('id_estado_pedido')->default(1);
            $table->timestamps();
            // Llaves Foráneas
            $table->foreign('id_usuario')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_estado_pedido')->references('id_estado_pedido')->on('estado_pedido');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
