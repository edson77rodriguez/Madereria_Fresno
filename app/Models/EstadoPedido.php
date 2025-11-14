<?php

// app/Models/EstadoPedido.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstadoPedido extends Model
{
    use HasFactory;

    protected $table = 'estados_pedido';
    protected $primaryKey = 'id_estado_pedido';
    protected $fillable = ['nombre'];

    /**
     * Relación uno a muchos con Pedidos
     */
    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_estado_pedido');
    }
}
?>