@extends('layouts.app')

@section('content')
<div class="container">
  <div class="card shadow-lg border-0">
    <div class="card-header bg-success text-white">
      <h4 class="mb-0">➕ Agregar nuevo producto</h4>
    </div>
    <div class="card-body">

      <!-- Mostrar errores -->
      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('productos.store') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nombre del producto</label>
          <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción</label>
          <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Stock</label>
          <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Precio (MXN)</label>
          <input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio') }}" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Guardar producto</button>
      </form>
    </div>
    <div class="card-footer text-center">
      <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">⬅ Volver a la lista</a>
    </div>
  </div>
</div>
@endsection
