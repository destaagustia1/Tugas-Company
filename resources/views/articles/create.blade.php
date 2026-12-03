@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card" style="background:#151515; border:1px solid #222">
        <div class="card-header text-white fw-bold">+ Tambah Article</div>
        <div class="card-body">
          <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label class="form-label text-white">Title</label>
              <input type="text" name="title" class="form-control bg-dark text-white" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Content</label>
              <textarea name="content" class="form-control bg-dark text-white" rows="4" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Author</label>
              <input type="text" name="author" class="form-control bg-dark text-white" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Status</label>
              <select name="status" class="form-select bg-dark text-white">
                <option value="QC Pass">QC Pass</option>
                <option value="QC Checking">QC Checking</option>
                <option value="Preorder">Preorder</option>
                <option value="On Machine">On Machine</option>
                <option value="Sample">Sample</option>
              </select>
            </div>
            {{-- INI YANG BARU - UPLOAD GAMBAR --}}
            <div class="mb-3">
              <label class="form-label text-white">Gambar</label>
              <input type="file" name="image" class="form-control bg-dark text-white" accept="image/*">
              <small class="text-secondary">Boleh kosong, nanti pake foto default. File akan masuk ke storage/articles/</small>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-danger">Simpan</button>
              <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection