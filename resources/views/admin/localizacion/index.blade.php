@extends('admin.dashboard')

@section('template_title')
    Localización
@endsection

@section('content')
<div class="container py-5">
    <div class="card-header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span id="card_title">{{ __('Gestión de Localización') }}</span>
        </div>
    </div>

    <div class="mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Países</h4>
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#createPaisModal">Crear País</button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($paises as $pais)
                        <tr>
                            <td>{{ $pais->id_pais }}</td>
                            <td>{{ $pais->nombre }}</td>
                            <td>
                                <form action="{{ route('admin.paises.destroy', $pais->id_pais) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $pais->id_pais }}', 'país')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Estados</h4>
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#createEstadoModal">Crear Estado</button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>País</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($estados as $estado)
                        <tr>
                            <td>{{ $estado->id_estado }}</td>
                            <td>{{ $estado->nombre }}</td>
                            <td>{{ $estado->pais->nombre }}</td>
                            <td>
                                <form action="{{ route('admin.estados.destroy', $estado->id_estado) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $estado->id_estado }}', 'estado')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Ciudades</h4>
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#createCiudadModal">Crear Ciudad</button>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ciudades as $ciudad)
                        <tr>
                            <td>{{ $ciudad->id_ciudad }}</td>
                            <td>{{ $ciudad->nombre }}</td>
                            <td>{{ $ciudad->estado->nombre }}</td>
                            <td>{{ $ciudad->estado->pais->nombre }}</td>
                            <td>
                                <form action="{{ route('admin.ciudades.destroy', $ciudad->id_ciudad) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{ $ciudad->id_ciudad }}', 'ciudad')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="createPaisModal" tabindex="-1" aria-labelledby="createPaisModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createPaisModalLabel">Crear Nuevo País</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.paises.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre_pais" class="form-label">Nombre del País</label>
                        <input type="text" name="nombre" id="nombre_pais" class="form-control" required>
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

<div class="modal fade" id="createEstadoModal" tabindex="-1" aria-labelledby="createEstadoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createEstadoModalLabel">Crear Nuevo Estado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.estados.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre_estado" class="form-label">Nombre del Estado</label>
                        <input type="text" name="nombre" id="nombre_estado" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_pais" class="form-label">País</label>
                        <select name="id_pais" id="id_pais" class="form-control" required>
                            <option value="">Selecciona un país</option>
                            @foreach ($paises as $pais)
                                <option value="{{ $pais->id_pais }}">{{ $pais->nombre }}</option>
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

<div class="modal fade" id="createCiudadModal" tabindex="-1" aria-labelledby="createCiudadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createCiudadModalLabel">Crear Nueva Ciudad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.ciudades.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nombre_ciudad" class="form-label">Nombre de la Ciudad</label>
                        <input type="text" name="nombre" id="nombre_ciudad" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_estado" class="form-label">Estado</label>
                        <select name="id_estado" id="id_estado" class="form-control" required>
                            <option value="">Selecciona un estado</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->id_estado }}">{{ $estado->nombre }}</option>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    function confirmDelete(id, tipo) {
        Swal.fire({
            title: 'Eliminar',
            text: '¿Estás seguro de que deseas eliminar este ' + tipo + '?',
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
                form.action = '{{ url("admin/localizacion") }}/' + tipo + 's/' + id;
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