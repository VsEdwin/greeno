@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-lg border-0">
      <div class="card-header bg-success text-white text-center">
        <h4 class="mb-0">Crear cuenta en 🌿 GreenNop</h4>
      </div>
      <div class="card-body">
        <!-- Mensajes de éxito -->
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Errores -->
        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ url('/register') }}">
          @csrf

          <div class="mb-3">
            <label for="name" class="form-label">Nombre completo</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <div class="form-text">Mínimo 6 caracteres.</div>
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-success w-100">Registrarme</button>
        </form>
      </div>
      <div class="card-footer text-center">
        ¿Ya tienes una cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a>
      </div>
    </div>
  </div>
</div>
@endsection
