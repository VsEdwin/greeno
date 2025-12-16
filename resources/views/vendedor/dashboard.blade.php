@extends('layouts.app')

@section('content')
<h2>Panel del Vendedor</h2>
<p>Registra nuevas ventas y consulta tus tickets.</p>
<a href="{{ route('ventas.create') }}" class="btn btn-success">Registrar nueva venta</a>
<a href="{{ route('ventas.index') }}" class="btn btn-outline-primary">Ver ventas realizadas</a>
@endsection
