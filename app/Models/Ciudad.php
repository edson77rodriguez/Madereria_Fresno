<?php

// app/Models/Ciudad.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ciudad extends Model
{
    use HasFactory;

    protected $table = 'ciudades';
    protected $primaryKey = 'id_ciudad';
    protected $fillable = ['nombre', 'id_estado'];

    /**
     * Relación muchos a uno con Estado
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado');
    }

    /**
     * Relación uno a muchos con Direcciones
     */
    public function direcciones(): HasMany
    {
        return $this->hasMany(Direccion::class, 'id_ciudad');
    }
}
?>