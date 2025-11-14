@extends('layouts.app')
<style>
    /* Estilos generales */
    :root {
        --color-primary: #5E2C04;
        --color-secondary: #8B4513;
        --color-accent: #ffc107;
        --color-text-dark: #212529;
        --color-text-light: #fef9f9;
    }

    .btn-madereria {
        background-color: var(--color-primary);
        color: var(--color-text-light);
        border-color: var(--color-primary);
        transition: background-color 0.3s ease;
    }

    .btn-madereria:hover {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: var(--color-text-light);
    }

    .table th, .table td {
        white-space: nowrap;
    }

    .table img {
        border: 1px solid #e9ecef;
    }

    .list-unstyled {
        padding-left: 0;
        list-style: none;
    }

    /* Responsivo para la tabla */
    @media (max-width: 768px) {
        .table thead {
            display: none;
        }

        .table, .table tbody, .table tr, .table td {
            display: block;
            width: 100%;
        }

        .table tr {
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .table td {
            text-align: center !important;
            padding: 0.5rem;
        }
        
        .table td:first-child {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .table td:first-child span {
            margin-top: 0.5rem;
            font-size: 1.25rem;
        }

        .table td:nth-child(2) {
            order: 3;
        }

        .table td:nth-child(3) {
            order: 2;
            font-size: 1.1rem;
            color: #6c757d;
        }
        
        .table td:nth-child(4) {
            order: 4;
            margin-top: 0.5rem;
        }

        .table td:nth-child(5) {
            order: 5;
            margin-top: 1rem;
        }
    }
</style>
@section('title', 'Carrito de Compras')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">
                    <i class="fas fa-shopping-cart me-2 text-primary"></i>Carrito de Compras
                </h3>
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($carritoItems->isEmpty())
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <h4>Tu carrito está vacío.</h4>
                    <p class="mb-0">¡Explora nuestra tienda y añade productos para tu próximo proyecto!</p>
                    <a href="{{ route('tienda.index') }}" class="btn btn-primary mt-3">Ir a la Tienda</a>
                </div>
            @else
                <div class="card p-4 shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-secondary">
                                    <th scope="col" class="fw-normal">Producto</th>
                                    <th scope="col" class="fw-normal text-center">Cantidad</th>
                                    <th scope="col" class="fw-normal">Precio Unitario</th>
                                    <th scope="col" class="fw-normal">Subtotal</th>
                                    <th scope="col" class="fw-normal text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($carritoItems as $item)
                                    <tr data-id="{{ $item->id_carrito }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $item->producto->imagen ? asset('storage/' . $item->producto->imagen) : asset('images/placeholder-product.jpg') }}" 
                                                     alt="{{ $item->producto->nombre }}" 
                                                     class="rounded me-3" style="width: 80px; height: 80px; object-fit: cover;">
                                                <span class="fw-bold">{{ $item->producto->nombre }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-inline-flex align-items-center">
                                                <button class="btn btn-sm btn-outline-secondary rounded-pill minus-btn" data-id="{{ $item->id_carrito }}">-</button>
                                                <input type="number" class="form-control text-center mx-2 cantidad-input" 
                                                       value="{{ $item->cantidad }}" min="1" style="width: 70px;">
                                                <button class="btn btn-sm btn-outline-secondary rounded-pill plus-btn" data-id="{{ $item->id_carrito }}">+</button>
                                            </div>
                                        </td>
                                        <td>${{ number_format($item->producto->precio, 2) }}</td>
                                        <td class="subtotal fw-bold">${{ number_format($item->cantidad * $item->producto->precio, 2) }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-danger rounded-pill remove-item-btn" data-id="{{ $item->id_carrito }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row justify-content-end">
                        <div class="col-lg-5">
                            <div class="bg-light p-4 rounded mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Total del Pedido</h5>
                                    <h4 class="mb-0 text-primary fw-bold total-carrito">${{ number_format($total, 2) }}</h4>
                                </div>
                                <p class="text-muted small">Los precios son válidos por 24 horas y no incluyen costo de envío. El costo de envío se cotizará con tu dirección de entrega.</p>
                                <button type="button" class="btn btn-madereria w-100 py-2 mt-3" data-bs-toggle="modal" data-bs-target="#configurarPedidoModal">
                                    <i class="fas fa-check-circle me-2"></i> Configurar y Confirmar Pedido
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal de Configuración de Pedido --}}
<div class="modal fade" id="configurarPedidoModal" tabindex="-1" aria-labelledby="configurarPedidoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="configurarPedidoModalLabel">
                    <i class="fas fa-edit me-2"></i> Detalles para tu Pedido
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="whatsapp-form">
                    <h6 class="fw-bold mb-3">Resumen del Carrito</h6>
                    <ul class="list-unstyled">
                        @foreach ($carritoItems as $item)
                            <li>
                                <span class="fw-bold">{{ $item->cantidad }}x</span> {{ $item->producto->nombre }}
                                <span class="float-end">${{ number_format($item->cantidad * $item->producto->precio, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Total:</h5>
                        <h4 class="text-primary fw-bold mb-0">${{ number_format($total, 2) }}</h4>
                    </div>

                    <h6 class="fw-bold mb-2">Información de Contacto</h6>
                    <p class="text-muted small">Usaremos este número para enviar la confirmación de tu pedido por WhatsApp.</p>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Número de WhatsApp</label>
                        <input type="tel" name="telefono" id="telefono" class="form-control" 
                               value="{{ $user->telefono ?? '' }}" placeholder="Ej: 527261234567" required>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-2">Dirección de Entrega</h6>
                    @if($user->direcciones->isNotEmpty())
                        <div class="mb-3">
                            <label for="id_direccion" class="form-label">Selecciona una dirección</label>
                            <select name="id_direccion" id="id_direccion" class="form-select" required>
                                <option value="" disabled selected>Elige una dirección de tu lista</option>
                                @foreach ($user->direcciones as $direccion)
                                    <option value="{{ $direccion->id_direccion }}">
                                        {{ $direccion->calle }}, {{ $direccion->ciudad->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>Aún no tienes direcciones registradas. Por favor, agrégalas en tu <a href="{{ route('cliente.perfil') }}">perfil</a>.
                        </div>
                    @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-madereria" 
                        {{ $user->direcciones->isEmpty() ? 'disabled' : '' }}>
                    <i class="fab fa-whatsapp me-2"></i> Enviar Pedido por WhatsApp
                </button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // CSRF Token para peticiones AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Lógica para actualizar la cantidad
        function updateCarritoItem(id, cantidad) {
            if (cantidad < 1) return;
            
            $.ajax({
                url: '{{ route("carrito.actualizar") }}',
                type: 'PUT',
                data: {
                    id_carrito: id,
                    cantidad: cantidad
                },
                success: function(response) {
                    if (response.success) {
                        const row = $('tr[data-id="' + id + '"]');
                        row.find('.subtotal').text('$' + response.subtotal);
                        $('.total-carrito').text('$' + response.total);
                        
                        Swal.fire({
                            icon: 'success',
                            title: '¡Actualizado!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false,
                            position: 'top-end',
                            toast: true
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', 'No se pudo actualizar la cantidad.', 'error');
                }
            });
        }

        // Lógica para eliminar el producto
        $(document).on('click', '.remove-item-btn', function() {
            const idCarrito = $(this).data('id');
            Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esto.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#5E2C04',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/carrito/eliminar/${idCarrito}`,
                        type: 'DELETE',
                        success: function(response) {
                            if (response.success) {
                                $('tr[data-id="' + idCarrito + '"]').fadeOut(300, function(){
                                    $(this).remove();
                                    $('.total-carrito').text('$' + response.total);
                                    if (response.total === 0) {
                                        location.reload(); // Recargar si el carrito está vacío
                                    }
                                });
                                Swal.fire('¡Eliminado!', response.message, 'success');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo eliminar el producto.', 'error');
                        }
                    });
                }
            });
        });

        // Eventos para los botones de cantidad y el input
        $(document).on('click', '.plus-btn', function() {
            const row = $(this).closest('tr');
            const idCarrito = row.data('id');
            const input = row.find('.cantidad-input');
            const cantidad = parseInt(input.val()) + 1;
            input.val(cantidad);
            updateCarritoItem(idCarrito, cantidad);
        });

        $(document).on('click', '.minus-btn', function() {
            const row = $(this).closest('tr');
            const idCarrito = row.data('id');
            const input = row.find('.cantidad-input');
            const cantidad = parseInt(input.val()) - 1;
            if (cantidad >= 1) {
                input.val(cantidad);
                updateCarritoItem(idCarrito, cantidad);
            }
        });

        $(document).on('change', '.cantidad-input', function() {
            const row = $(this).closest('tr');
            const idCarrito = row.data('id');
            const cantidad = parseInt($(this).val());
            updateCarritoItem(idCarrito, cantidad);
        });
        
        // Lógica para el formulario de WhatsApp en el modal
        $('#whatsapp-form').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const numeroWhatsApp = form.find('#telefono').val();
            const direccionSeleccionada = form.find('#id_direccion option:selected').text();
            
            let mensaje = `¡Hola, Maderería El Fresno!\n\nMe gustaría confirmar mi pedido. Aquí está el detalle:\n\n`;

            $('tbody tr').each(function() {
                const nombre = $(this).find('td:eq(0) span').text().trim();
                const cantidad = $(this).find('.cantidad-input').val();
                const subtotal = $(this).find('.subtotal').text().trim();
                mensaje += `- ${cantidad}x ${nombre} (${subtotal})\n`;
            });

            const total = $('.total-carrito').text().trim();
            mensaje += `\n*Total estimado:* ${total}\n\n`;
            mensaje += `*Detalles de entrega:*\n`;
            mensaje += `*Dirección:* ${direccionSeleccionada}\n`;
            mensaje += `*Número de contacto:* ${numeroWhatsApp}\n\n`;
            mensaje += `Por favor, confírmenme el pedido y el costo de envío. ¡Gracias!`;
            
            const mensajeCodificado = encodeURIComponent(mensaje);
            const whatsappUrl = `https://wa.me/${numeroWhatsApp}?text=${mensajeCodificado}`;
            
            window.open(whatsappUrl, '_blank');
            $('#configurarPedidoModal').modal('hide');
        });
    });
</script>
@endsection