<?php

// app/Models/DetallePedido.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePedido extends Model
{
    use HasFactory;

    protected $table = 'detalles_pedido';
    protected $primaryKey = 'id_detalle_pedido';
    protected $fillable = ['cantidad', 'precio_compra', 'id_pedido', 'id_producto'];

    /**
     * Relación muchos a uno con Pedido
     */
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'id_pedido');
    }

    /**
     * Relación muchos a uno con Producto
     */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
