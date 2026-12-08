 <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('nombre_producto', 100);
            $table->integer('stock');
            $table->decimal('precio', 20, 2);
            $table->text('descripcion_texto')->nullable();
            $table->enum('edicion', ['normal', 'limitada'])->default('normal'); // Nuevo campo para estado del producto
            $table->enum('destacado', ['si', 'no'])->default('no'); // Nuevo campo para estado del producto
            $table->unsignedBigInteger('id_categoria');
            $table->unsignedBigInteger('id_estado_producto')->default(1);
            $table->timestamps();
            // Llaves Foráneas
            $table->foreign('id_categoria')->references('id_categoria')->on('categoria_productos');
            $table->foreign('id_estado_producto')->references('id_estado_producto')->on('estado_producto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
