@extends('layouts.app')
<style>
/* Estilos generales y variables */
:root {
    --color-primary: #5E2C04;
    --color-secondary: #8B4513;
    --color-accent: #ffc107;
    --color-text-dark: #212529;
    --color-text-light: #fef9f9;
}

/* Estilos de la tarjeta de producto */
.product-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.product-image-container {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.product-image-container img {
    height: 100%;
    width: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image-container img {
    transform: scale(1.1);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .image-overlay {
    opacity: 1;
}

.quick-view {
    font-weight: 600;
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

/* Estilos para el modal de producto */
.product-gallery {
    position: relative;
}

#mainProductImage {
    max-height: 400px;
    width: 100%;
    object-fit: contain;
}

.thumbnail-container {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 10px;
    margin-top: 15px;
}

.thumbnail-img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.thumbnail-img:hover, .thumbnail-img.active {
    border-color: var(--color-accent);
}

.quantity-selector {
    display: flex;
    align-items: center;
}

.quantity-selector button {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f1f1f1;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.quantity-selector button:hover {
    background-color: #e0e0e0;
}

.quantity-input {
    width: 50px;
    height: 36px;
    margin: 0 5px;
    text-align: center;
}

.specifications li {
    padding: 5px 0;
    border-bottom: 1px solid #eee;
}

.specifications li:last-child {
    border-bottom: none;
}

/* Responsivo */
@media (max-width: 768px) {
    #mainProductImage {
        max-height: 250px;
    }
    
    .modal-body .row > div {
        margin-bottom: 20px;
    }
}
</style>
@section('title', 'Tienda - Maderería el Fresno')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                <h2 class="mb-0">
                    <i class="fas fa-boxes me-2 text-primary"></i>Catálogo de Productos
                </h2>
                <div class="d-flex flex-wrap mt-2 mt-lg-0">
                    <div class="me-2 mb-2">
                        <select class="form-select" id="categoria-select" onchange="window.location.href = this.value;">
                            <option value="{{ route('tienda.index') }}">Todas las categorías</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ route('tienda.index', ['categoria' => $categoria->slug]) }}"
                                    {{ request('categoria') == $categoria->slug ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group mb-2" style="max-width: 250px;">
                        <input type="text" class="form-control" placeholder="Buscar productos..." id="searchInput">
                        <button class="btn btn-primary" type="button" onclick="searchProducts()"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="product-list">
                @forelse ($productos as $producto)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm product-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="product-image-container">
                                <img src="{{ $producto->imagen ? asset('storage/' . $producto->imagen) : asset('images/placeholder-product.jpg') }}" 
                                    class="card-img-top" 
                                    alt="{{ $producto->nombre }}"
                                    loading="lazy">
                                <div class="image-overlay">
                                    <button class="btn btn-sm btn-outline-light quick-view" data-id="{{ $producto->id_producto }}" data-bs-toggle="modal" data-bs-target="#quickViewModal">
                                        <i class="fas fa-eye me-1"></i> Vista rápida
                                    </button>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary mb-2 align-self-start">{{ $producto->categoria->nombre }}</span>
                                <h5 class="card-title fw-bold mb-2">{{ $producto->nombre }}</h5>
                                <p class="card-text text-muted mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($producto->descripcion, 100) }}</p>
                                <div class="mb-3">
                                    <span class="fw-bold h4">${{ number_format($producto->precio, 2) }}</span>
                                </div>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-madereria agregar-carrito-card" data-id="{{ $producto->id_producto }}">
                                        <i class="fas fa-shopping-cart me-2"></i> Agregar al carrito
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning text-center py-4">
                            <i class="fas fa-box-open fa-2x mb-3"></i>
                            <h4>No hay productos disponibles</h4>
                            <p class="mb-0">Actualmente no tenemos productos en esta categoría.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            @if ($productos->hasPages())
                <div class="mt-5">
                    {{ $productos->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal de Vista Rápida --}}
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            {{-- El contenido se carga dinámicamente con AJAX --}}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function searchProducts() {
        var query = document.getElementById('searchInput').value;
        if (query) {
            window.location.href = '{{ route("tienda.index") }}?search=' + encodeURIComponent(query);
        } else {
            window.location.href = '{{ route("tienda.index") }}';
        }
    }
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function searchProducts() {
        var query = document.getElementById('searchInput').value;
        var url = new URL('{{ route("tienda.index") }}');
        if (query) {
            url.searchParams.set('search', query);
        } else {
            url.searchParams.delete('search');
        }
        window.location.href = url.toString();
    }

    $(document).ready(function() {
        // Manejador del campo de búsqueda al presionar "Enter"
        $('#searchInput').on('keyup', function(e) {
            if (e.key === 'Enter') {
                searchProducts();
            }
        });

        // Lógica para agregar productos al carrito desde la tarjeta de producto
        $(document).on('click', '.agregar-carrito-card', function(e) {
            e.preventDefault();
            var idProducto = $(this).data('id');
            var button = $(this);
            handleAddToCart(idProducto, 1, button);
        });

        // Lógica para mostrar el modal de vista rápida
        $(document).on('click', '.quick-view', function(e) {
            e.preventDefault();
            var productId = $(this).data('id');
            var modalContent = $('#quickViewModal .modal-content');
            
            // Mostrar estado de carga
            modalContent.html(`
                <div class="modal-body text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-3">Cargando producto...</p>
                </div>
            `);
            
            $.ajax({
                url: `/productos/${productId}/quickview`, // Asegúrate de tener esta ruta en Laravel
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(html) {
                    modalContent.html(html);
                    initModalEvents();
                },
                error: function() {
                    modalContent.html(`
                        <div class="modal-body text-center py-5">
                            <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                            <p>No se pudo cargar la información del producto.</p>
                            <button class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    `);
                }
            });
        });

        // Lógica para agregar productos al carrito desde el modal
        $(document).on('submit', '#addToCartForm', function(e) {
            e.preventDefault();
            var form = $(this);
            var idProducto = form.find('input[name="id_producto"]').val();
            var cantidad = form.find('input[name="cantidad"]').val();
            var button = form.find('button[type="submit"]');
            handleAddToCart(idProducto, cantidad, button);
        });

        // Función para manejar la lógica de agregar al carrito de manera centralizada
        function handleAddToCart(idProducto, cantidad, button) {
            var originalText = button.html();
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Agregando...');

            $.ajax({
                url: '{{ route("carrito.agregar") }}',
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    id_producto: idProducto,
                    cantidad: cantidad
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Agregado!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false,
                        position: 'top-end',
                        toast: true
                    });
                    
                    // Opcional: Actualizar contador del carrito en el header
                    // $('.cart-count').text(response.cartCount);
                },
                error: function(xhr) {
                    let errorMessage = 'Hubo un problema al agregar el producto.';
                    if (xhr.status === 401) {
                        errorMessage = 'Debes iniciar sesión para agregar productos al carrito.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonColor: '#5E2C04'
                    });
                },
                complete: function() {
                    button.prop('disabled', false).html(originalText);
                }
            });
        }
        
        // Eventos del modal una vez que se carga el contenido
        function initModalEvents() {
            // Lógica para cambiar la imagen principal al hacer clic en una miniatura
            $('.thumbnail-img').on('click', function() {
                $('.thumbnail-img').removeClass('active');
                $(this).addClass('active');
                $('#mainProductImage').attr('src', $(this).data('full'));
            });

            // Lógica para los botones de cantidad en el modal
            $('.quantity-minus').on('click', function() {
                var input = $(this).siblings('.quantity-input');
                var currentVal = parseInt(input.val());
                if (!isNaN(currentVal) && currentVal > 1) {
                    input.val(currentVal - 1);
                }
            });

            $('.quantity-plus').on('click', function() {
                var input = $(this).siblings('.quantity-input');
                var currentVal = parseInt(input.val());
                if (!isNaN(currentVal)) {
                    input.val(currentVal + 1);
                }
            });
        }
    });
</script>
@endsection
@endsection