@extends('layouts.app')
@section('content')
<div class="container py-4">
  <h4 class="fw-bold mb-4">Products ({{ count($products) }})</h4>

  {{-- TOMBOL TAMBAH - cuma admin yang login yang liat --}}
  @auth
  <div class="mb-3">
    <a href="{{ route('products.create') }}" class="btn btn-danger btn-sm">+ Tambah Product</a>
  </div>
  @endauth

  <div class="row g-3">
    @foreach($products as $p)
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card h-100 overflow-hidden">
        <div style="height:140px; background:#1e1e1e; overflow:hidden">
          <img src="{{ asset('images/' . $p->image . '.jpg') }}" 
               onerror="this.onerror=null; this.src='https://placehold.co/300x200/1e1e1e/FFF?text={{ $p->title }}';"
               alt="{{ $p->title }}"
               style="width:100%; height:100%; object-fit:cover;">
        </div>
        <div class="card-body p-3">
          <span class="badge bg-danger mb-2" style="font-size:10px">{{ $p->status }}</span>
          <h6 class="fw-bold small mb-1">{{ $p->title }}</h6>
          <p class="small text-secondary mb-2" style="font-size:11px">{{ Str::limit($p->description, 40) }}</p>
          <a href="{{ route('products.show', $p->id) }}" class="btn btn-outline-light btn-sm w-100 mb-2" style="font-size:11px">Detail</a>

          {{-- CRUD - cuma admin yang login yang liat --}}
          @auth
          <div class="d-flex gap-1">
            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-outline-warning btn-sm flex-fill" style="font-size:11px">Edit</a>
            <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin hapus {{ $p->title }}?')">
              @csrf @method('DELETE')
              <button class="btn btn-outline-secondary btn-sm w-100" style="font-size:11px">Hapus</button>
            </form>
          </div>
          @endauth
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection