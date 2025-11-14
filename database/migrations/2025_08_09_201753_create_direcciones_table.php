<?php
// Migración 6: Creación de la tabla 'direcciones'
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Una tabla separada para direcciones.
        Schema::create('direcciones', function (Blueprint $table) {
            $table->id('id_direccion');
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario')->onDelete('cascade');
            $table->string('calle');
            $table->foreignId('id_pais')->constrained('paises', 'id_pais');
            $table->foreignId('id_estado')->constrained('estados', 'id_estado');
            $table->foreignId('id_ciudad')->constrained('ciudades', 'id_ciudad');
            $table->string('codigo_postal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direcciones');
    }
};
?>