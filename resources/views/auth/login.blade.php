@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-4">
    <h3>Iniciar sesión</h3>
    <form method="POST" action="{{ url('/login') }}">
      @csrf
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
      </div>
      <div class="mb-3">
        <label>Contraseña</label>
        <input type="password" name="password" class="form-control">
      </div>
      <button class="btn btn-success w-100">Entrar</button>
    </form>
    <a href="{{ route('register') }}">Crear cuenta</a>
  </div>
</div>
@endsection
