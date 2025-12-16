@extends('layouts.app')
@section('content')
<h3>Ticket de venta #{{ $venta->id }}</h3>
<p>Cliente: {{ $venta->user->name ?? 'Desconocido' }}</p>
<p>Fecha: {{ $venta->created_at }}</p>
<table class="table table-bordered">
  <thead><tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
  <tbody>
  @foreach($venta->detalles as $d)
  <tr>
    <td>{{ $d->producto->nombre }}</td>
    <td>{{ $d->cantidad }}</td>
    <td>${{ $d->subtotal }}</td>
  </tr>
  @endforeach
  </tbody>
</table>
<h4>Total: ${{ $venta->total }}</h4>
<button class="btn btn-outline-success" onclick="window.print()">Imprimir Ticket</button>
@endsection
