@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card" style="background:#151515; border:1px solid #222">
        <div class="card-header text-white fw-bold">Edit Article</div>
        <div class="card-body">
          <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
              <label class="form-label text-white">Title</label>
              <input type="text" name="title" class="form-control bg-dark text-white" value="{{ $article->title }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Content</label>
              <textarea name="content" class="form-control bg-dark text-white" rows="4" required>{{ $article->content }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Author</label>
              <input type="text" name="author" class="form-control bg-dark text-white" value="{{ $article->author }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Status</label>
              <select name="status" class="form-select bg-dark text-white">
                <option value="QC Pass" {{ $article->status=='QC Pass'?'selected':'' }}>QC Pass</option>
                <option value="QC Checking" {{ $article->status=='QC Checking'?'selected':'' }}>QC Checking</option>
                <option value="Preorder" {{ $article->status=='Preorder'?'selected':'' }}>Preorder</option>
                <option value="On Machine" {{ $article->status=='On Machine'?'selected':'' }}>On Machine</option>
                <option value="Sample" {{ $article->status=='Sample'?'selected':'' }}>Sample</option>
              </select>
            </div>
            {{-- FOTO LAMA + UPLOAD BARU --}}
            <div class="mb-3">
              <label class="form-label text-white">Gambar Saat Ini</label><br>
              @if(!empty($article->image) && $article->image !== '-')
                <img src="{{ str_starts_with($article->image, 'images/') ? asset($article->image) : asset('storage/'.$article->image) }}" style="width:200px; height:150px; object-fit:cover; border-radius:8px; border:1px solid #333;">
                <div><small class="text-secondary">{{ $article->image }}</small></div>
              @else
                <div class="text-secondary">No Image</div>
              @endif
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Ganti Gambar (Kosongkan kalau tidak diganti)</label>
              <input type="file" name="image" class="form-control bg-dark text-white" accept="image/*">
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-danger">Update</button>
              <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection