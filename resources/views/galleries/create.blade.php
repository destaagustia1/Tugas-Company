@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:600px;">
  <div class="card p-4" style="background:#151515; border:1px solid #222;">
    <h5 class="text-white fw-bold text-center mb-4">Tambah Gallery</h5>
    <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <label class="text-white small">Judul</label>
      <input type="text" name="title" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" required>
      <label class="text-white small">Kategori</label>
      <input type="text" name="kategori" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" required>
      <label class="text-white small">Deskripsi</label>
      <textarea name="description" rows="3" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" required></textarea>
      <label class="text-white small">Foto (boleh kosong, nanti pake foto lama)</label>
      <input type="file" name="image" class="form-control mb-3" style="background:#222; color:#fff; border:1px solid #333;" accept="image/*">
      <button class="btn btn-danger w-100">Simpan</button>
      <a href="{{ route('galleries.index') }}" class="btn btn-outline-secondary w-100 mt-2">Kembali</a>
    </form>
  </div>
</div>
@endsection