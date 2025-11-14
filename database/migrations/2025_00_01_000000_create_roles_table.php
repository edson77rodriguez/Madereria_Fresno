<?php
// Migración 4: Creación de la tabla 'roles'
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Esta tabla almacena los roles de los usuarios, como 'admin', 'empleado' y 'cliente'.
        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_rol');
            $table->string('nombre')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
?>