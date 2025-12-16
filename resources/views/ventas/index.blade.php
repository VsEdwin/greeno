@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-success mb-0">🧾 Lista de Ventas</h3>
    <a href="{{ route('ventas.create') }}" class="btn btn-success">➕ Nueva venta</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($ventas->isEmpty())
    <div class="alert alert-info text-center">No hay ventas registradas aún.</div>
  @else
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-success">
      <tr>
        <th>#</th>
        <th>Fecha</th>
        <th>Cliente</th>
        <th>Total (MXN)</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($ventas as $venta)
        <tr>
          <td>{{ $venta->id }}</td>
          <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
          <td>{{ $venta->cliente ?? 'N/A' }}</td>
          <td>${{ number_format($venta->total, 2) }}</td>
          <td>
            <a href="{{ route('ventas.show', $venta) }}" class="btn btn-outline-info btn-sm">Ver</a>
            <a href="{{ route('ventas.ticket', $venta) }}" class="btn btn-outline-secondary btn-sm">Ticket</a>
            <form action="{{ route('ventas.destroy', $venta) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar esta venta?')">Eliminar</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  @endif
</div>
@endsection
