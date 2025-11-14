<?php

// app/Models/Pedido.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';
    protected $primaryKey = 'id_pedido';
    protected $fillable = ['total', 'id_usuario', 'id_estado_pedido'];

    /**
     * Relación muchos a uno con Usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    /**
     * Relación muchos a uno con EstadoPedido
     */
    public function estadoPedido(): BelongsTo
    {
        return $this->belongsTo(EstadoPedido::class, 'id_estado_pedido');
    }

    /**
     * Relación uno a muchos con DetallesPedido
     */
    public function detallesPedido(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'id_pedido');
    }
}
?>