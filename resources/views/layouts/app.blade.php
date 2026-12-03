<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT XIN LIANG INDONESIA</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dark-xinliang.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top px-4 py-3">
  <a class="navbar-brand fw-bold" href="/">PT XIN <span>LIANG INDONESIA</span></a>
  <div class="ms-auto d-flex gap-2 align-items-center flex-wrap">
      <a href="/" class="btn btn-sm {{ request()->is('/') ? 'btn-danger' : 'btn-outline-light' }}">Home</a>
      <a href="/about" class="btn btn-sm {{ request()->is('about') ? 'btn-danger' : 'btn-outline-light' }}">About</a>
      <a href="/products" class="btn btn-sm {{ request()->is('products*') ? 'btn-danger' : 'btn-outline-light' }}">Products</a>
      <a href="/articles" class="btn btn-sm {{ request()->is('articles*') ? 'btn-danger' : 'btn-outline-light' }}">Artikel</a>
      <a href="/galleries" class="btn btn-sm {{ request()->is('galleries*') ? 'btn-danger' : 'btn-outline-light' }}">Galeri</a>
      <a href="/contact" class="btn btn-sm {{ request()->is('contact') ? 'btn-danger' : 'btn-outline-light' }}">Contact</a>

      @guest
        <a href="/login" class="btn btn-sm btn-danger">Login</a>
      @endguest

      @auth
        <a href="/admin/dashboard" class="btn btn-sm {{ request()->is('admin*') ? 'btn-danger' : 'btn-outline-light' }}">Dashboard</a>
        <span class="text-white small d-none d-md-inline">{{ auth()->user()->name ?? auth()->user()->email }}</span>
        <form action="/logout" method="POST" class="d-inline m-0">
          @csrf
          <button type="submit" class="btn btn-sm btn-danger">Logout</button>
        </form>
      @endauth
  </div>
</nav>
<main class="py-2">@yield('content')</main>
<footer class="text-center py-4 mt-5"><small class="text-secondary">&copy; PT XIN LIANG INDONESIA </small></footer>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>