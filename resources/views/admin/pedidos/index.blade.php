@extends('admin.dashboard')

@section('template_title')
    Pedidos
@endsection

@section('content')
<div class="container py-5">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span id="card_title">{{ __('Pedidos') }}</span>
        </div>
    </div>

    <div class="container mt-4">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID Pedido</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pedidos as $pedido)
                        <tr>
                            <td>{{ $pedido->id_pedido }}</td>
                            <td>{{ $pedido->usuario->nombre }} {{ $pedido->usuario->apellido }}</td>
                            <td>${{ number_format($pedido->total, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $pedido->estadoPedido->nombre == 'pendiente' ? 'warning' : ($pedido->estadoPedido->nombre == 'en proceso' ? 'info' : 'success') }}">
                                    {{ ucfirst($pedido->estadoPedido->nombre) }}
                                </span>
                            </td>
                            <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <button class="btn btn-sm btn-info p-1" data-bs-toggle="modal" data-bs-target="#viewPedidoModal{{ $pedido->id_pedido }}">Ver</button>
                                    <button class="btn btn-sm btn-primary p-1" data-bs-toggle="modal" data-bs-target="#updateEstadoModal{{ $pedido->id_pedido }}">Actualizar Estado</button>
                                    <form action="{{ route('admin.pedidos.destroy', $pedido->id_pedido) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $pedido->id_pedido }}')">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="viewPedidoModal{{ $pedido->id_pedido }}" tabindex="-1" aria-labelledby="viewPedidoModalLabel{{ $pedido->id_pedido }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="viewPedidoModalLabel{{ $pedido->id_pedido }}">Detalles del Pedido #{{ $pedido->id_pedido }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h6>Información del Cliente</h6>
                                        <p><strong>Nombre:</strong> {{ $pedido->usuario->nombre }} {{ $pedido->usuario->apellido }}</p>
                                        <p><strong>Teléfono:</strong> {{ $pedido->usuario->telefono }}</p>
                                        <hr>
                                        <h6>Productos</h6>
                                        <ul class="list-group">
                                            @foreach($pedido->detallesPedido as $detalle)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $detalle->producto->nombre }}</strong>
                                                        <br>
                                                        <small>Precio por unidad: ${{ number_format($detalle->precio_compra, 2) }}</small>
                                                    </div>
                                                    <span class="badge bg-secondary rounded-pill">Cantidad: {{ $detalle->cantidad }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="updateEstadoModal{{ $pedido->id_pedido }}" tabindex="-1" aria-labelledby="updateEstadoModalLabel{{ $pedido->id_pedido }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="updateEstadoModalLabel{{ $pedido->id_pedido }}">Actualizar Estado del Pedido #{{ $pedido->id_pedido }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('admin.pedidos.update', $pedido->id_pedido) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label for="id_estado_pedido_{{ $pedido->id_pedido }}" class="form-label">Nuevo Estado</label>
                                                <select name="id_estado_pedido" id="id_estado_pedido_{{ $pedido->id_pedido }}" class="form-control" required>
                                                    <option value="1" {{ $pedido->id_estado_pedido == 1 ? 'selected' : '' }}>Pendiente</option>
                                                    <option value="2" {{ $pedido->id_estado_pedido == 2 ? 'selected' : '' }}>En Proceso</option>
                                                    <option value="3" {{ $pedido->id_estado_pedido == 3 ? 'selected' : '' }}>Completo</option>
                                                </select>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-primary me-3">Guardar</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Eliminar',
            text: '¿Estás seguro de que deseas eliminar este pedido? Esta acción es irreversible.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("admin/pedidos") }}/' + id;
                form.innerHTML = '@csrf @method("DELETE")';
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    @endif
</script>
@endsection