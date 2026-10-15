@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:800px">
  <a href="/products" class="small text-secondary text-decoration-none">← Back</a>
  <div class="row g-4 mt-2">
    <div class="col-md-5">
      <div class="rounded-3 overflow-hidden" style="height:260px; background:#1e1e1e; border:1px solid #2a2a2a">
        <img src="{{ asset('images/' . $product->image . '.jpg') }}" 
             onerror="this.onerror=null; this.src='https://placehold.co/400x400/1e1e1e/FFF?text={{ $product->title }}';"
             style="width:100%; height:100%; object-fit:cover;">
      </div>
    </div>
    <div class="col-md-7">
      <span class="badge bg-danger mb-2">{{ $product->status }}</span>
      <h4 class="fw-bold">{{ $product->title }}</h4>
      <p class="small text-secondary">{{ $product->description }}</p>
      <div class="card p-3 mt-3">
        <small class="text-secondary">Teknologi: <b class="text-white">{{ $product->teknologi }}</b></small><br>
        <small class="text-secondary">Material: <b class="text-white">{{ $product->material }}</b></small>
      </div>
    </div>
  </div>
</div>
@endsection