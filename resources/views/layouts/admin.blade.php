<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - @yield('title','Dashboard')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{ background:#f8f9fa; margin:0; }

  .topbar{ background:#800000; height:60px; display:flex; align-items:center; justify-content:space-between; padding:0 20px; position:fixed; top:0; left:0; right:0; z-index:1000; }
  .topbar .brand{ font-weight:800; line-height:1.1; color:#fff; text-transform:uppercase; }
  .topbar .brand small{ display:block; font-size:11px; font-weight:600; letter-spacing:1px; color:#f5c6c6; }
  .topbar a{ color:#fff; text-decoration:none; font-weight:500; margin-left:18px; }
  .topbar a:hover{ color:#ffdddd; }
  .sidebar{ background:#2b2b2b; width:220px; position:fixed; top:60px; bottom:0; left:0; padding:20px 0; color:#fff; }
  .sidebar h5{ padding:0 20px 15px; font-weight:700; border-bottom:1px solid #4a4a4a; }
  .sidebar a{ display:block; color:#fff; text-decoration:none; padding:10px 20px; }
  .sidebar a:hover, .sidebar a.active{ background:#800000; border-left:4px solid #fff; }
  .main{ margin-left:220px; margin-top:60px; padding:25px; min-height:calc(100vh - 60px); }
  .footer{ text-align:center; color:#666; font-size:13px; padding:20px 0; border-top:1px solid #dee2e6; margin-top:30px; }
  /* Tombol-tombol di dashboard ikut maroon */
  .btn-primary{ background:#800000 !important; border-color:#800000 !important; }
  .btn-primary:hover{ background:#660000 !important; border-color:#660000 !important; }
</style>
</head>
<body>
<div class="topbar">
  <div class="brand">SISTEM INFORMASI<small>PT XIN LIANG INDONESIA</small></div>
  <div>
    <a href="{{ route('home') }}">Lihat Website</a>
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
  </div>
</div>

<div class="sidebar">
  <h5>Admin Menu</h5>
  <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
  <a href="{{ route('products.index') }}">Data Product</a>
  <a href="{{ route('articles.index') }}">Data Artikel</a>
  <a href="{{ route('galleries.index') }}">Data Galeri</a>
  <a href="{{ route('about') }}">Profil Perusahaan</a>
</div>

<div class="main">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @yield('content')
  <div class="footer">© 2026 PT XIN LIANG INDONESIA. All rights reserved.</div>
</div>
</body>
</html>