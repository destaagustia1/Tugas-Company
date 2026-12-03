@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:700px;">
  <div class="card text-center" style="background:#151515; border:1px solid #222;">
    @if($gallery->image && $gallery->image !== '-')
      <img src="{{ str_starts_with($gallery->image, 'images') ? asset($gallery->image) : asset('storage/'.$gallery->image) }}" style="width:100%; height:350px; object-fit:cover; border-radius:8px 8px 0 0;">
    @endif
    <div class="card-body">
      <span class="badge bg-danger mb-2">{{ $gallery->kategori }}</span>
      <h4 class="fw-bold text-white">{{ $gallery->title }}</h4>
      <p style="color:#aaa;">{{ $gallery->description }}</p>
      <div class="d-flex gap-2 justify-content-center mt-3">
        <a href="{{ route('galleries.edit', $gallery->id) }}" class="btn btn-warning btn-sm px-4">Edit</a>
        <a href="{{ route('galleries.index') }}" class="btn btn-outline-secondary btn-sm px-4">Kembali</a>
      </div>
    </div>
  </div>
</div>
@endsection