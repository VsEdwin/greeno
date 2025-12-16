@extends('layouts.app')

@section('content')
<div class="container">
  <h3 class="mb-4 text-success">🧾 Nueva Venta - GreenNop</h3>

  {{-- Mensajes de error --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('ventas.store') }}">
    @csrf

    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        Productos disponibles
      </div>

      <div class="card-body">
        @forelse($productos->where('stock','>',0) as $p)
          <div class="row align-items-center mb-3 border-bottom pb-2">
            
            <div class="col-md-4 fw-bold">
              {{ $p->nombre }}
            </div>

            <div class="col-md-3">
              <span class="badge bg-secondary">
                ${{ number_format($p->precio, 2) }}
              </span>
            </div>

            <div class="col-md-3">
              <input type="number"
                     name="cantidad[]"
                     class="form-control"
                     min="0"
                     max="{{ $p->stock }}"
                     placeholder="Cantidad">
              <small class="text-muted">
                Stock disponible: {{ $p->stock }}
              </small>
            </div>

            <input type="hidden" name="producto_id[]" value="{{ $p->id }}">
            <input type="hidden" name="precio[]" value="{{ $p->precio }}">
          </div>
        @empty
          <div class="alert alert-warning text-center">
            No hay productos disponibles para vender.
          </div>
        @endforelse
      </div>

      <div class="card-footer text-end">
        <button class="btn btn-success px-4">
          Registrar Venta
        </button>
        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">
          Cancelar
        </a>
      </div>
    </div>
  </form>
</div>
@endsection
