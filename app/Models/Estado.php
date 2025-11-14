<?php

// app/Models/Estado.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    use HasFactory;

    protected $table = 'estados';
    protected $primaryKey = 'id_estado';
    protected $fillable = ['nombre', 'id_pais'];

    /**
     * Relación uno a muchos con Ciudades
     */
    public function ciudades(): HasMany
    {
        return $this->hasMany(Ciudad::class, 'id_estado');
    }

    /**
     * Relación muchos a uno con Pais
     */
    public function pais(): BelongsTo
    {
        return $this->belongsTo(Pais::class, 'id_pais');
    }
}
?>