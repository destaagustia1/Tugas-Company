@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:600px;">
  <div class="card p-4" style="background:#151515; border:1px solid #222;">
    <h5 class="text-white fw-bold text-center mb-4">Tambah / Edit Gallery</h5>
    <form action="{{ isset($gallery) ? route('galleries.update', $gallery->id) : route('galleries.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @if(isset($gallery)) @method('PUT') @endif

      <label class="text-white small">Judul</label>
      <input type="text" name="title" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" value="{{ $gallery->title ?? old('title') }}" required>

      <label class="text-white small">Kategori</label>
      <input type="text" name="kategori" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" value="{{ $gallery->kategori ?? old('kategori') }}" required>

      <label class="text-white small">Deskripsi</label>
      <textarea name="description" rows="3" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" required>{{ $gallery->description ?? old('description') }}</textarea>

      <label class="text-white small">Foto</label>
      <input type="file" name="image" class="form-control mb-2" style="background:#222; color:#fff; border:1px solid #333;" accept="image/*">
      <small class="text-secondary d-block mb-3">* Kosongkan kalau tidak mau ganti foto</small>

      @if(isset($gallery) && $gallery->image && $gallery->image !== '-')
        <label class="text-white small">Foto Saat Ini:</label>
        <img src="{{ str_starts_with($gallery->image, 'images') ? asset($gallery->image) : asset('storage/'.$gallery->image) }}" style="width:100%; height:180px; object-fit:cover; border-radius:8px;" class="mb-3">
        <small class="text-secondary d-block text-center mb-2">{{ $gallery->image }}</small>
      @endif

      <button class="btn btn-danger w-100">Simpan</button>
      <a href="{{ route('galleries.index') }}" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
    </form>
  </div>
</div>
@endsection