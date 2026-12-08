<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_productos', function (Blueprint $table) {
            $table->id('id_categoria');
            $table->string('nombre_categoria', 100);
            $table->unsignedBigInteger('id_estado_categoria');

            // Llave Foránea
            $table->foreign('id_estado_categoria')->references('id_estado_categoria')->on('estado_categoria');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categoria_productos');
    }
};
