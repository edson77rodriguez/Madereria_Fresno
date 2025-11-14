@extends('layouts.app')

@section('title', 'Mi Perfil - Maderería el Fresno')

@section('styles')
<style>
    :root {
        --color-primary: #2b2118;
        --color-secondary: #5a4a3a;
        --color-accent: #c19a6b;
        --color-light: #f8f5f2;
        --color-white: #ffffff;
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
        --shadow-md: 0 4px 12px rgba(0,0,0,0.12);
        --shadow-lg: 0 8px 24px rgba(0,0,0,0.16);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Estilos base */
    .profile-section {
        background-color: var(--color-light);
        min-height: calc(100vh - 120px);
        padding: 3rem 0;
    }

    /* Tarjetas */
    .profile-card {
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        overflow: hidden;
        background-color: var(--color-white);
        margin-bottom: 1.5rem;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .card-header {
        background-color: var(--color-primary);
        color: white;
        padding: 1.25rem 1.5rem;
        border-bottom: none;
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: var(--color-primary);
        position: relative;
        padding-bottom: 12px;
        margin-bottom: 1.5rem;
    }

    .card-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--color-accent);
    }

    /* Perfil de usuario */
    .profile-img-container {
        position: relative;
        margin: 0 auto 1.5rem;
        width: 150px;
        height: 150px;
    }

    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: var(--shadow-sm);
        border-radius: 50%;
    }

    .profile-name {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 0.5rem;
    }

    .profile-info {
        margin-bottom: 1.5rem;
    }

    .profile-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .profile-info-item i {
        width: 24px;
        color: var(--color-accent);
        margin-right: 0.75rem;
    }

    /* Botones */
    .btn-accent {
        background-color: var(--color-accent);
        color: var(--color-primary);
        border: none;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        transition: var(--transition);
        box-shadow: 0 2px 8px rgba(193, 154, 107, 0.3);
    }

    .btn-accent:hover {
        background-color: #b38a5a;
        color: var(--color-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(193, 154, 107, 0.4);
    }

    .btn-outline-accent {
        border: 2px solid var(--color-accent);
        color: var(--color-accent);
        background: transparent;
        font-weight: 600;
        transition: var(--transition);
    }

    .btn-outline-accent:hover {
        background-color: var(--color-accent);
        color: var(--color-primary);
    }

    /* Listas */
    .list-group-item {
        border-left: none;
        border-right: none;
        padding: 1.25rem 1.5rem;
        transition: var(--transition);
    }

    .list-group-item:hover {
        background-color: rgba(193, 154, 107, 0.05);
    }

    /* Acordeón de pedidos */
    .accordion-item {
        border: none;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-sm);
    }

    .accordion-button {
        font-weight: 500;
        padding: 1.25rem 1.5rem;
        background-color: var(--color-white);
    }

    .accordion-button:not(.collapsed) {
        background-color: rgba(193, 154, 107, 0.1);
        color: var(--color-primary);
        box-shadow: none;
    }

    .accordion-button:focus {
        box-shadow: none;
    }

    .order-badge {
        font-size: 0.75rem;
        padding: 0.5em 0.75em;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Tabla de pedidos */
    .order-table {
        width: 100%;
    }

    .order-table th {
        font-weight: 600;
        color: var(--color-primary);
        border-bottom: 2px solid rgba(43, 33, 24, 0.1);
    }

    .order-table td {
        border-bottom: 1px solid rgba(43, 33, 24, 0.05);
    }

    /* Estado vacío */
    .empty-state {
        text-align: center;
        padding: 3rem 0;
    }

    .empty-state-icon {
        font-size: 3rem;
        color: var(--color-accent);
        margin-bottom: 1.5rem;
    }

    /* Modales */
    .modal-content {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .modal-header {
        background-color: var(--color-primary);
        color: white;
        border-bottom: none;
    }

    .btn-close {
        filter: invert(1);
        opacity: 0.8;
    }

    .btn-close:hover {
        opacity: 1;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .profile-section {
            padding: 2rem 0;
        }
    }

    @media (max-width: 768px) {
        .profile-img-container {
            width: 120px;
            height: 120px;
        }
        
        .accordion-button {
            padding: 1rem;
        }
    }

    @media (max-width: 576px) {
        .profile-section {
            padding: 1.5rem 0;
        }
        
        .card-title {
            font-size: 1.25rem;
        }
    }
</style>
@endsection

@section('content')
<section class="profile-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <!-- Tarjeta de perfil -->
                <div class="card profile-card">
                    <div class="card-body text-center py-4">
                        <div class="profile-img-container">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->nombre.' '.$user->apellido) }}&background=5a4a3a&color=fff&size=150" 
                                 alt="Avatar" class="profile-img">
                        </div>
                        <h4 class="profile-name">{{ $user->nombre }} {{ $user->apellido }}</h4>
                        
                        <div class="profile-info text-start">
                            <div class="profile-info-item">
                                <i class="fas fa-envelope"></i>
                                <span>{{ $user->correo_electronico }}</span>
                            </div>
                            
                            @if($user->telefono)
                                <div class="profile-info-item">
                                    <i class="fas fa-phone-alt"></i>
                                    <span>{{ $user->telefono }}</span>
                                </div>
                            @else
                                <div class="d-grid gap-2 mb-3">
                                    <button class="btn btn-outline-accent" data-bs-toggle="modal" data-bs-target="#agregarTelefonoModal">
                                        <i class="fas fa-phone-alt me-2"></i> Agregar Teléfono
                                    </button>
                                </div>
                            @endif
                        </div>
                        
                        <a href="{{ route('tienda.index') }}" class="btn btn-accent w-100">
                            <i class="fas fa-plus-circle me-2"></i> Nuevo Pedido
                        </a>
                    </div>
                </div>
                
                <!-- Tarjeta de direcciones -->
                <div class="card profile-card">
                    <div class="card-body">
                        <h5 class="card-title">Mis Direcciones</h5>
                        
                        @if($user->direcciones->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach ($user->direcciones as $direccion)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <p class="mb-1 fw-medium">{{ $direccion->calle }}</p>
                                            <small class="text-muted">
                                                {{ $direccion->ciudad->nombre }}, {{ $direccion->estado->nombre }}, {{ $direccion->pais->nombre }}
                                            </small>
                                        </div>
                                        @if($loop->first)
                                            <span class="badge bg-light text-dark">Principal</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="fas fa-map-marker-alt empty-state-icon"></i>
                                <h5 class="mb-3">No tienes direcciones registradas</h5>
                                <p class="text-muted mb-4">Agrega una dirección para recibir tus pedidos</p>
                            </div>
                        @endif
                        
                        <button class="btn btn-outline-accent w-100 mt-3" data-bs-toggle="modal" data-bs-target="#createDireccionModal">
                            <i class="fas fa-plus-circle me-2"></i> Agregar Dirección
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <!-- Tarjeta de pedidos -->
                <div class="card profile-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title mb-0">Historial de Pedidos</h5>
                            <span class="badge bg-light text-dark">{{ $user->pedidos->count() }} pedidos</span>
                        </div>
                        
                        @if($user->pedidos->count() > 0)
                        <div class="accordion" id="pedidosAccordion">
                            @foreach ($user->pedidos as $pedido)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-{{ $pedido->id_pedido }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $pedido->id_pedido }}" aria-expanded="false"
                                            aria-controls="collapse-{{ $pedido->id_pedido }}">
                                            <div class="d-flex flex-column flex-md-row w-100 align-items-md-center">
                                                <div class="me-md-4 mb-2 mb-md-0">
                                                    <span class="d-block fw-medium">Pedido #{{ $pedido->id_pedido }}</span>
                                                    <small class="text-muted">{{ $pedido->created_at->format('d M Y') }}</small>
                                                </div>
                                                <div class="ms-md-auto d-flex flex-column flex-md-row align-items-md-center">
                                                    <span class="fw-medium me-md-3 mb-2 mb-md-0">${{ number_format($pedido->total, 2) }}</span>
                                                    <span class="order-badge bg-{{ $pedido->estadoPedido->nombre == 'pendiente' ? 'warning' : ($pedido->estadoPedido->nombre == 'en proceso' ? 'info' : 'success') }}">
                                                        {{ ucfirst($pedido->estadoPedido->nombre) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $pedido->id_pedido }}" class="accordion-collapse collapse"
                                        aria-labelledby="heading-{{ $pedido->id_pedido }}" data-bs-parent="#pedidosAccordion">
                                        <div class="accordion-body pt-0">
                                            <div class="table-responsive">
                                                <table class="order-table">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-start">Producto</th>
                                                            <th class="text-end">Cantidad</th>
                                                            <th class="text-end">Precio</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($pedido->detallesPedido as $detalle)
                                                        <tr>
                                                            <td class="text-start">{{ $detalle->producto->nombre }}</td>
                                                            <td class="text-end">{{ $detalle->cantidad }}</td>
                                                            <td class="text-end">${{ number_format($detalle->precio_compra, 2) }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="2" class="text-end">Total:</th>
                                                            <th class="text-end">${{ number_format($pedido->total, 2) }}</th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @else
                        <div class="empty-state">
                            <i class="fas fa-box-open empty-state-icon"></i>
                            <h5 class="mb-3">Aún no has realizado pedidos</h5>
                            <p class="text-muted mb-4">Explora nuestro catálogo y realiza tu primer pedido</p>
                            <a href="{{ route('tienda.index') }}" class="btn btn-accent">
                                <i class="fas fa-plus-circle me-2"></i> Realizar Primer Pedido
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal para agregar teléfono -->
<div class="modal fade" id="agregarTelefonoModal" tabindex="-1" aria-labelledby="agregarTelefonoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('cliente.update.telefono') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="agregarTelefonoModalLabel">Agregar Teléfono</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Número de Teléfono</label>
                        <input type="tel" name="telefono" id="telefono" class="form-control" placeholder="Ej: 5512345678" required>
                        <div class="form-text">Usaremos este número para contactarte sobre tus pedidos</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Teléfono</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para agregar dirección -->
<div class="modal fade" id="createDireccionModal" tabindex="-1" aria-labelledby="createDireccionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDireccionModalLabel">Agregar Nueva Dirección</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('cliente.direcciones.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="calle" class="form-label">Calle y Número*</label>
                            <input type="text" name="calle" id="calle" class="form-control" placeholder="Ej: Av. Principal #123" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="codigo_postal" class="form-label">Código Postal*</label>
                            <input type="text" name="codigo_postal" id="codigo_postal" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_pais" class="form-label">País*</label>
                            <select name="id_pais" id="id_pais" class="form-select" required>
                                <option value="">Selecciona un país</option>
                                @foreach ($paises as $pais)
                                    <option value="{{ $pais->id_pais }}">{{ $pais->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="id_estado" class="form-label">Estado*</label>
                            <select name="id_estado" id="id_estado" class="form-select" required>
                                <option value="">Selecciona un estado</option>
                                @foreach ($estados as $estado)
                                    <option value="{{ $estado->id_estado }}">{{ $estado->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="id_ciudad" class="form-label">Ciudad*</label>
                            <select name="id_ciudad" id="id_ciudad" class="form-select" required>
                                <option value="">Selecciona una ciudad</option>
                                @foreach ($ciudades as $ciudad)
                                    <option value="{{ $ciudad->id_ciudad }}">{{ $ciudad->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end pt-2">
                        <button type="button" class="btn btn-outline-secondary me-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Dirección</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

@endsection