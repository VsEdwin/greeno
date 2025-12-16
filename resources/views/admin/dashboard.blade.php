@extends('layouts.app')

@section('content')
<h2>Panel del Administrador</h2>
<p>Gestiona productos, ventas y usuarios desde aquí.</p>
<a href="{{ route('productos.index') }}" class="btn btn-primary">Administrar Productos</a>
<a href="{{ route('ventas.index') }}" class="btn btn-success">Ver Ventas</a>
@endsection
