@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card" style="background:#151515; border:1px solid #222">
        <img src="{{ asset('images/' . $product->image . '.jpg') }}" onerror="this.onerror=null; this.src='https://placehold.co/800x400/1e1e1e/FFF?text={{ $product->title }}';" style="height:350px; object-fit:cover;">
        <div class="card-body">
          <span class="badge bg-danger">{{ $product->status }}</span>
          <h4 class="fw-bold text-white mt-2">{{ $product->title }}</h4>
          <p style="color:#aaa;">{{ $product->description }}</p>
          <div class="d-flex gap-2">
            @auth
              <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
              <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                @csrf @method('DELETE')
                <button class="btn btn-outline-secondary btn-sm">Hapus</button>
              </form>
            @endauth
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection