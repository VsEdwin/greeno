@extends('layouts.app')

@section('content')
<div class="text-center">
  <h2 class="text-success">🌿 Bienvenido a GreenNop</h2>
  <p>Consulta los productos disponibles elaborados con nopal.</p>
  <a href="{{ route('cliente.productos') }}" class="btn btn-outline-success mt-3">
    Ver productos disponibles
  </a>
</div>
@endsection
