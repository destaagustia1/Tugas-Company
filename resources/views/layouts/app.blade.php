<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT XIN LIANG</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark-xinliang.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top px-4 py-3">
  <a class="navbar-brand fw-bold" href="/">PT XIN <span>LIANG</span></a>
  <div class="ms-auto d-flex gap-2">
      <a href="/" class="btn btn-sm {{ request()->is('/') ? 'btn-danger' : 'btn-outline-light' }}">Home</a>
      <a href="/about" class="btn btn-sm {{ request()->is('about') ? 'btn-danger' : 'btn-outline-light' }}">About</a>
      <a href="/products" class="btn btn-sm btn-danger">Products</a>
      <a href="/contact" class="btn btn-sm {{ request()->is('contact') ? 'btn-danger' : 'btn-outline-light' }}">Contact</a>
  </div>
</nav>
<main class="py-2">@yield('content')</main>
<footer class="text-center py-4 mt-5"><small class="text-secondary">&copy; PT XIN LIANG </small></footer>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>