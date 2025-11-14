<div class="modal-header bg-primary text-white">
    <h5 class="modal-title">{{ $producto->nombre }}</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <div class="row">
        <div class="col-md-6">
            <div class="product-gallery mb-4">
                <img src="{{ $producto->imagen ? asset('storage/'.$producto->imagen) : asset('images/placeholder-product.jpg') }}" 
                     class="img-fluid rounded" 
                     alt="{{ $producto->nombre }}"
                     id="mainProductImage">
                
                @if($producto->imagenes_adicionales)
                    <div class="thumbnail-container mt-3">
                        @foreach(json_decode($producto->imagenes_adicionales) as $imagen)
                            <img src="{{ asset('storage/'.$imagen) }}" 
                                 class="thumbnail-img" 
                                 alt="Vista adicional {{ $loop->iteration }}"
                                 onclick="document.getElementById('mainProductImage').src = this.src">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="product-details">
                <span class="badge bg-secondary mb-2">{{ $producto->categoria->nombre }}</span>
                
                @if($producto->descuento > 0)
                    <div class="price-container mb-3">
                        <span class="current-price text-danger fs-3 fw-bold">
                            ${{ number_format($producto->precio_con_descuento, 2) }}
                        </span>
                        <span class="original-price text-decoration-line-through text-muted ms-2">
                            ${{ number_format($producto->precio, 2) }}
                        </span>
                        <span class="discount-badge bg-danger text-white ms-2">
                            -{{ $producto->descuento }}%
                        </span>
                    </div>
                @else
                    <div class="price-container mb-3">
                        <span class="current-price fs-3 fw-bold">
                            ${{ number_format($producto->precio, 2) }}
                        </span>
                    </div>
                @endif
                
                <div class="product-description mb-4">
                    <h6 class="text-uppercase">Descripción</h6>
                    <p>{{ $producto->descripcion }}</p>
                </div>
                
                <div class="specifications mb-4">
                    <h6 class="text-uppercase">Especificaciones</h6>
                    <ul class="list-unstyled">
                        <li><strong>Stock:</strong> {{ $producto->inventario > 0 ? 'Disponible' : 'Agotado' }}</li>
                    </ul>
                </div>
                
                <div class="product-actions">
                    <form id="addToCartForm" class="d-flex align-items-center">
                        @csrf
                        <input type="hidden" name="id_producto" value="{{ $producto->id_producto }}">
                        
                        <div class="quantity-selector me-3">
                            <button type="button" class="btn btn-outline-secondary quantity-minus">-</button>
                            <input type="number" name="cantidad" value="1" min="1" max="{{ $producto->stock }}" class="form-control text-center quantity-input">
                            <button type="button" class="btn btn-outline-secondary quantity-plus">+</button>
                        </div>
                        
                        <button type="submit" class="btn btn-madereria flex-grow-1">
                            <i class="fas fa-shopping-cart me-2"></i> Agregar al carrito
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>