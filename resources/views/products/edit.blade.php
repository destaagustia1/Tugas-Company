@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card" style="background:#151515; border:1px solid #222">
        <div class="card-header text-white fw-bold">Edit Product</div>
        <div class="card-body">
          <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
              <label class="form-label text-white">Title</label>
              <input type="text" name="title" class="form-control bg-dark text-white" value="{{ $product->title }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Deskripsi</label>
              <textarea name="description" class="form-control bg-dark text-white" rows="4" required>{{ $product->description }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Status</label>
              <select name="status" class="form-select bg-dark text-white">
                <option value="QC Pass" {{ $product->status=='QC Pass'?'selected':'' }}>QC Pass</option>
                <option value="QC Checking" {{ $product->status=='QC Checking'?'selected':'' }}>QC Checking</option>
                <option value="Preorder" {{ $product->status=='Preorder'?'selected':'' }}>Preorder</option>
                <option value="On Machine" {{ $product->status=='On Machine'?'selected':'' }}>On Machine</option>
                <option value="Sample" {{ $product->status=='Sample'?'selected':'' }}>Sample</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Gambar Saat Ini</label><br>
              <img src="{{ asset('images/' . $product->image . '.jpg') }}" onerror="this.onerror=null; this.src='https://placehold.co/300x200/1e1e1e/FFF?text=No+Image';" style="width:200px; height:150px; object-fit:cover; border-radius:8px; border:1px solid #333;">
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Ganti Gambar (Kosongkan kalau tidak diganti)</label>
              <input type="file" name="image" class="form-control bg-dark text-white" accept="image/*">
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-danger">Update</button>
              <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection