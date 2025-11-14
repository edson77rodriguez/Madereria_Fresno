<?php
// Migración 10: Creación de la tabla 'detalles_pedido'
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Una tabla intermedia (pivote) para conectar pedidos y productos.
        // Esto permite que un pedido tenga múltiples productos.
        Schema::create('detalles_pedido', function (Blueprint $table) {
            $table->id('id_detalle_pedido');
            $table->foreignId('id_pedido')->constrained('pedidos', 'id_pedido')->onDelete('cascade');
            $table->foreignId('id_producto')->constrained('productos', 'id_producto')->onDelete('cascade');
            $table->integer('cantidad');
            $table->decimal('precio_compra', 8, 2); // Precio del producto en el momento de la compra
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_pedido');
    }
};
?>