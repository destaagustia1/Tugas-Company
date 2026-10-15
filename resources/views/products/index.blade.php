@extends('layouts.app')
@section('content')
<div class="container py-4">
  <h4 class="fw-bold mb-4">Products ({{ count($products) }})</h4>
  <div class="row g-3">
    @foreach($products as $p)
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card h-100 overflow-hidden">
        {{-- INI FIX UTAMA --}}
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
          <a href="{{ route('products.show', $p->id) }}" class="btn btn-outline-light btn-sm w-100" style="font-size:11px">Detail</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection