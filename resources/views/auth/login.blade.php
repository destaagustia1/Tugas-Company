@extends('layouts.app')
@section('content')
<div class="container py-5" style="max-width:450px">
  <div class="card p-4" style="background:#151515; border:1px solid #222">
    <h3 class="fw-bold text-white text-center">Login Admin</h3>
    <p class="text-secondary text-center small">PT XIN LIANG</p>

    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="/login" method="POST">
      @csrf
      <label class="text-secondary">Email</label>
      <input type="email" name="email" class="form-control mb-3 bg-dark text-white" placeholder="admin@gmail.com" required>
      <label class="text-secondary">Password</label>
      <input type="password" name="password" class="form-control mb-3 bg-dark text-white" placeholder="password" required>
      <button class="btn w-100 text-white" style="background:#7A0C0C">Login</button>
    </form>
    <a href="/" class="btn btn-outline-light w-100 mt-2">Kembali ke Home</a>
  </div>
</div>
@endsection