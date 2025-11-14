<?php

// app/Models/Pais.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pais extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'paises';
    // Clave primaria
    protected $primaryKey = 'id_pais';
    // Campos que se pueden asignar masivamente
    protected $fillable = ['nombre'];

    /**
     * Relación uno a muchos con Estados
     */
    public function estados(): HasMany
    {
        return $this->hasMany(Estado::class, 'id_pais');
    }
}
?>