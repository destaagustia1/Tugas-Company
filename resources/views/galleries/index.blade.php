@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="text-center mb-4">
    <h3 class="fw-bold text-white m-0">Galleries <span class="text-danger">PT XIN LIANG INDONESIA</span></h3>
    <small class="text-secondary">({{ count($galleries) }} Data)</small>
    <div class="mt-3">
      <a href="{{ route('galleries.create') }}" class="btn btn-danger btn-sm px-4">+ Tambah Gallery</a>
    </div>
  </div>

  <div class="row g-4 justify-content-center">
    @foreach($galleries as $g)
    <div class="col-md-6 col-lg-4 col-xl-3 d-flex">
      <div class="card h-100 w-100 text-center" style="background:#151515; border:1px solid #222">
        @if($g->image && $g->image !== '-')
          <img src="{{ str_starts_with($g->image, 'images/') ? asset($g->image) : asset('storage/'.$g->image) }}" class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $g->title }}">
        @else
          <div class="d-flex align-items-center justify-content-center" style="height:200px; background:#222; color:#666;">No Image</div>
        @endif
        <div class="card-body d-flex flex-column">
          <span class="badge bg-danger mb-2 align-self-center">{{ $g->kategori }}</span>
          <h6 class="fw-bold text-white">{{ $g->title }}</h6>
          <p class="small" style="color:#888;">{{ Str::limit($g->description, 80) }}</p>
          <div class="d-flex gap-2 w-100 mt-auto">
            <a href="{{ route('galleries.show', $g->id) }}" class="btn btn-outline-danger btn-sm flex-fill">Detail</a>
            <a href="{{ route('galleries.edit', $g->id) }}" class="btn btn-outline-warning btn-sm flex-fill">Edit</a>
            <form action="{{ route('galleries.destroy', $g->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin hapus?')">
              @csrf @method('DELETE')
              <button class="btn btn-outline-secondary btn-sm w-100">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection