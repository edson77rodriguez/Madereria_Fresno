<?php
// Migración 10: Creación de la tabla 'pedidos'
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Almacena la información de cada pedido de los clientes.
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario')->onDelete('cascade');
            $table->decimal('total', 10, 2);
            $table->foreignId('id_estado_pedido')->constrained('estados_pedido', 'id_estado_pedido');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
?>