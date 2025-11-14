@extends('admin.dashboard')

@section('template_title')
    Productos
@endsection

@section('content')
<div class="container py-5">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span id="card_title">{{ __('Productos') }}</span>
            <div class="float-right">
                <button class="btn btn-dark me-3" data-bs-toggle="modal" data-bs-target="#createProductoModal">
                    {{ __('Crear Nuevo Producto') }}
                </button>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            @foreach ($productos as $producto)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        <img src="{{ asset('storage/' . $producto->imagen) }}" class="card-img-top" alt="{{ $producto->nombre }}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title text-center">{{ $producto->nombre }}</h5>
                                <p class="card-text">{{ Str::limit($producto->descripcion, 50) }}</p>
                                <p class="card-text"><strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}</p>
                                <p class="card-text"><strong>Inventario:</strong> {{ $producto->inventario }}</p>
                                <p class="card-text"><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</p>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button class="btn btn-info btn-sm me-2" data-bs-toggle="modal" data-bs-target="#viewProductoModal{{ $producto->id_producto }}">Ver</button>
                                <button class="btn btn-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editProductoModal{{ $producto->id_producto }}">Editar</button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $producto->id_producto }}')">Eliminar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Ver Producto -->
                <div class="modal fade" id="viewProductoModal{{ $producto->id_producto }}" tabindex="-1" aria-labelledby="viewProductoModalLabel{{ $producto->id_producto }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="viewProductoModalLabel{{ $producto->id_producto }}">Detalles del Producto</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <img src="{{ asset('storage/' . $producto->imagen) }}" class="img-fluid mb-3" alt="{{ $producto->nombre }}">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>Nombre:</strong> {{ $producto->nombre }}</li>
                                    <li class="list-group-item"><strong>Descripción:</strong> {{ $producto->descripcion }}</li>
                                    <li class="list-group-item"><strong>Precio:</strong> ${{ number_format($producto->precio, 2) }}</li>
                                    <li class="list-group-item"><strong>Inventario:</strong> {{ $producto->inventario }}</li>
                                    <li class="list-group-item"><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</li>
                                </ul>
                            </div>
                            <div class="modal-footer d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Editar Producto -->
                <div class="modal fade" id="editProductoModal{{ $producto->id_producto }}" tabindex="-1" aria-labelledby="editProductoModalLabel{{ $producto->id_producto }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editProductoModalLabel{{ $producto->id_producto }}">Editar Producto</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="{{ route('admin.productos.update', $producto->id_producto) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label for="edit_nombre_{{ $producto->id_producto }}" class="form-label">Nombre</label>
                                        <input type="text" name="nombre" id="edit_nombre_{{ $producto->id_producto }}" value="{{ old('nombre', $producto->nombre) }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit_descripcion_{{ $producto->id_producto }}" class="form-label">Descripción</label>
                                        <textarea name="descripcion" id="edit_descripcion_{{ $producto->id_producto }}" class="form-control" rows="3" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit_precio_{{ $producto->id_producto }}" class="form-label">Precio</label>
                                        <input type="number" name="precio" id="edit_precio_{{ $producto->id_producto }}" value="{{ old('precio', $producto->precio) }}" class="form-control" step="0.01" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit_inventario_{{ $producto->id_producto }}" class="form-label">Inventario</label>
                                        <input type="number" name="inventario" id="edit_inventario_{{ $producto->id_producto }}" value="{{ old('inventario', $producto->inventario) }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit_categoria_{{ $producto->id_producto }}" class="form-label">Categoría</label>
                                        <select name="id_categoria" id="edit_categoria_{{ $producto->id_producto }}" class="form-control" required>
                                            @foreach($categorias as $categoria)
                                                <option value="{{ $categoria->id_categoria }}" {{ $producto->id_categoria == $categoria->id_categoria ? 'selected' : '' }}>
                                                    {{ $categoria->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="edit_imagen_{{ $producto->id_producto }}" class="form-label">Imagen (Opcional)</label>
                                        <input type="file" name="imagen" id="edit_imagen_{{ $producto->id_producto }}" class="form-control">
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen actual" class="img-thumbnail" width="100">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-3">Guardar Cambios</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Crear Producto -->
    <div class="modal fade" id="createProductoModal" tabindex="-1" aria-labelledby="createProductoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createProductoModalLabel">Crear Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('admin.productos.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="create_nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="create_nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="create_descripcion" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="create_precio" class="form-label">Precio</label>
                            <input type="number" name="precio" id="create_precio" class="form-control" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_inventario" class="form-label">Inventario</label>
                            <input type="number" name="inventario" id="create_inventario" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_categoria" class="form-label">Categoría</label>
                            <select name="id_categoria" id="create_categoria" class="form-control" required>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="create_imagen" class="form-label">Imagen</label>
                            <input type="file" name="imagen" id="create_imagen" class="form-control" required>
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
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Eliminar',
            text: '¿Estás seguro de que deseas eliminar este producto?',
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
                form.action = '{{ url("admin/productos") }}/' + id;
                form.innerHTML = '@csrf @method("DELETE")';
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Alertas de SweetAlert con las variables de sesión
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