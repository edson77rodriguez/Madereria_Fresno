@extends('admin.dashboard')

@section('template_title')
    Usuarios
@endsection

@section('content')
<div class="container py-5">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span id="card_title">{{ __('Usuarios') }}</span>
            <div class="float-right">
                <button class="btn btn-dark me-3" data-bs-toggle="modal" data-bs-target="#createUsuarioModal">
                    {{ __('Crear Nuevo Usuario') }}
                </button>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            @foreach ($usuarios as $usuario)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
    <div class="card h-100">
        <div class="card-body d-flex flex-column justify-content-between">
            <div>
                <h5 class="card-title text-center">{{ $usuario->nombre }} {{ $usuario->apellido }}</h5>

                <p class="card-text"><strong>ID:</strong> {{ $usuario->id_usuario }}</p>
                <p class="card-text"><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
                <p class="card-text"><strong>Apellido:</strong> {{ $usuario->apellido }}</p>
                <p class="card-text"><strong>Correo:</strong> {{ $usuario->correo_electronico }}</p>
                <p class="card-text"><strong>Teléfono:</strong> {{ $usuario->telefono }}</p>
                <p class="card-text"><strong>Rol:</strong> {{ $usuario->rol ? $usuario->rol->nombre : 'Sin rol' }}</p>
            </div>

            <!-- Botones con ajuste de tamaño -->
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button class="btn btn-info btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#viewUsuarioModal{{ $usuario->id_usuario }}">
                    Ver
                </button>
                <button class="btn btn-primary btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#editUsuarioModal{{ $usuario->id_usuario }}">
                    Editar
                </button>
                <button type="button" class="btn btn-danger btn-sm flex-fill" onclick="confirmDelete('{{ $usuario->id_usuario }}')">
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>


                <!-- Modal Ver Usuario -->
                <div class="modal fade" id="viewUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="viewUsuarioModalLabel{{ $usuario->id_usuario }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="viewUsuarioModalLabel{{ $usuario->id_usuario }}">Detalles del Usuario</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong>ID:</strong> {{ $usuario->id_usuario }}</li>
                                    <li class="list-group-item"><strong>Nombre:</strong> {{ $usuario->nombre }}</li>
                                    <li class="list-group-item"><strong>Apellido:</strong> {{ $usuario->apellido }}</li>
                                    <li class="list-group-item"><strong>Correo:</strong> {{ $usuario->correo_electronico }}</li>
                                    <li class="list-group-item"><strong>Teléfono:</strong> {{ $usuario->telefono }}</li>
                                    <li class="list-group-item"><strong>Rol:</strong> {{ $usuario->rol ? $usuario->rol->nombre : 'Sin rol' }}</li>
                                </ul>
                            </div>
                            <div class="modal-footer d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Editar Usuario -->
                <div class="modal fade" id="editUsuarioModal{{ $usuario->id_usuario }}" tabindex="-1" aria-labelledby="editUsuarioModalLabel{{ $usuario->id_usuario }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editUsuarioModalLabel{{ $usuario->id_usuario }}">Editar Usuario</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="{{ route('admin.usuarios.update', $usuario->id_usuario) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label for="nombre_{{ $usuario->id_usuario }}" class="form-label">Nombre(s)</label>
                                        <input type="text" name="nombre" id="nombre_{{ $usuario->id_usuario }}" value="{{ old('nombre', $usuario->nombre) }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="apellido_{{ $usuario->id_usuario }}" class="form-label">Apellidos</label>
                                        <input type="text" name="apellido" id="apellido_{{ $usuario->id_usuario }}" value="{{ old('apellido', $usuario->apellido) }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="telefono_{{ $usuario->id_usuario }}" class="form-label">Teléfono</label>
                                        <input type="tel" name="telefono" id="telefono_{{ $usuario->id_usuario }}" value="{{ old('telefono', $usuario->telefono) }}" class="form-control" required>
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

    <!-- Modal Crear Usuario -->
    <div class="modal fade" id="createUsuarioModal" tabindex="-1" aria-labelledby="createUsuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createUsuarioModalLabel">Crear Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('admin.usuarios.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="create_nombre" class="form-label">Nombre(s)</label>
                            <input type="text" name="nombre" id="create_nombre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_apellido" class="form-label">Apellidos</label>
                            <input type="text" name="apellido" id="create_apellido" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_correo" class="form-label">Correo Electrónico</label>
                            <input type="email" name="correo_electronico" id="create_correo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_telefono" class="form-label">Teléfono</label>
                            <input type="tel" name="telefono" id="create_telefono" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_contrasena" class="form-label">Contraseña</label>
                            <input type="password" name="contrasena" id="create_contrasena" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="create_contrasena_confirm" class="form-label">Confirmar Contraseña</label>
                            <input type="password" name="contrasena_confirmation" id="create_contrasena_confirm" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_rol" class="form-label">Rol</label>
                            <select name="id_rol" id="id_rol" class="form-control" required>
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->id_rol }}">{{ $rol->nombre }}</option>
                                @endforeach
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
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Eliminar',
            text: '¿Estás seguro de que deseas eliminar este usuario?',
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
                form.action = '{{ url("admin/usuarios") }}/' + id;
                form.innerHTML = '@csrf @method("DELETE")';
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // Funciones para SweetAlert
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