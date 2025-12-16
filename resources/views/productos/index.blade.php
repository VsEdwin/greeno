@extends('layouts.app')

@section('content')
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-success">📦 Gestión de Productos</h3>
    <a href="{{ route('productos.create') }}" class="btn btn-success">
      + Nuevo Producto
    </a>
  </div>

  {{-- Mensaje de éxito --}}
  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-striped table-hover mb-0 align-middle">
        <thead class="table-success">
          <tr class="text-center">
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Estado</th>
            <th width="140">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($productos as $producto)
          <tr class="text-center">
            <td>{{ $producto->id }}</td>
            <td class="text-start">{{ $producto->nombre }}</td>
            <td class="text-start">{{ $producto->descripcion }}</td>
            <td>${{ number_format($producto->precio, 2) }}</td>
            <td>
              @if($producto->stock > 0)
                <span class="badge bg-primary">{{ $producto->stock }}</span>
              @else
                <span class="badge bg-danger">Sin stock</span>
              @endif
            </td>
            <td>
              @if($producto->activo)
                <span class="badge bg-success">Activo</span>
              @else
                <span class="badge bg-secondary">Inactivo</span>
              @endif
            </td>
            <td>
              @if($producto->activo)
                <form action="{{ route('productos.destroy', $producto) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('¿Eliminar este producto?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger btn-sm">
                    Eliminar
                  </button>
                </form>
              @else
                <span class="text-muted small">No disponible</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4">
              No hay productos registrados
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
