<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>GreenNop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('home') }}">🌿 GreenNop</a>
    @auth
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-outline-light">Salir</button>
    </form>
    @endauth
  </div>
</nav>
<div class="container mt-4">
  @yield('content')
</div>
</body>
</html>
