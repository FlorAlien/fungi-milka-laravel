<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Guarda con qué pago de Mercado Pago se hizo cada pedido.
     * - string: los ids de Mercado Pago son números enormes (más de 10 dígitos), así que no los guardamos como int.
     * - nullable: los pedidos viejos (o creados sin Mercado Pago) quedan con NULL.
     * - unique: la base de datos NO deja repetir un mismo pago en dos pedidos. MySQL permite varios NULL en una columna unique.
     */
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('id_pago', 50)->nullable()->unique()->after('id_estado_pedido');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropUnique(['id_pago']);
            $table->dropColumn('id_pago');
        });
    }
};
