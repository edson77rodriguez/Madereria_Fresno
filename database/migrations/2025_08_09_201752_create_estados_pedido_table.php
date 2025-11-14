<?php
// Migración 9: Creación de la tabla 'estados_pedido'
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Esta tabla almacena los posibles estados que puede tener un pedido.
        Schema::create('estados_pedido', function (Blueprint $table) {
            $table->id('id_estado_pedido');
            $table->string('nombre')->unique(); // Ej. 'pendiente', 'procesando', 'enviado', 'entregado'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estados_pedido');
    }
};
?>