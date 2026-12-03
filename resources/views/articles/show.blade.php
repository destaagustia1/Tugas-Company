@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card" style="background:#151515; border:1px solid #222">
        @if(!empty($article->image) && $article->image !== '-')
          <img src="{{ str_starts_with($article->image, 'images/') ? asset($article->image) : asset('storage/'.$article->image) }}" class="card-img-top" style="height:350px; object-fit:cover;" alt="{{ $article->title }}">
        @else
          <div class="d-flex align-items-center justify-content-center" style="height:350px; background:#222; color:#666;">No Image</div>
        @endif
        <div class="card-body">
          @php $badge = match($article->status){ 'QC Pass'=>'bg-success','QC Checking'=>'bg-warning text-dark','Preorder'=>'bg-primary','On Machine'=>'bg-danger','Sample'=>'bg-secondary', default=>'bg-dark' }; @endphp
          <span class="badge {{ $badge }}">{{ $article->status }}</span>
          <h4 class="fw-bold text-white mt-2">{{ $article->title }}</h4>
          <p style="color:#aaa;">{{ $article->content }}</p>
          <hr style="border-color:#222">
          <p class="text-white mb-1"><b>Author:</b> {{ $article->author }}</p>
          <p class="text-white mb-3"><b>Status:</b> {{ $article->status }}</p>
          <div class="d-flex gap-2">
            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection