@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="text-center mb-4">
    <h3 class="fw-bold text-white m-0">Articles <span class="text-danger">PT XIN LIANG INDONESIA</span></h3>
    <small class="text-secondary">({{ count($articles) }} Data) • Table: articles</small>
    <div class="mt-3">
      <a href="{{ route('articles.create') }}" class="btn btn-danger btn-sm px-4">+ Tambah Article</a>
    </div>
  </div>

  <div class="row g-4 justify-content-center">
    @foreach($articles as $a)
    <div class="col-md-6 col-lg-4 col-xl-3 d-flex">
      <div class="card h-100 w-100 text-center" style="background:#151515; border:1px solid #222">
        {{-- FOTO ARTICLE - ini yang selama ini ga ada --}}
        @if(!empty($a->image) && $a->image !== '-')
          <img src="{{ str_starts_with($a->image, 'images/') ? asset($a->image) : asset('storage/'.$a->image) }}" class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $a->title }}">
        @else
          <div class="d-flex align-items-center justify-content-center" style="height:200px; background:#222; color:#666;">No Image</div>
        @endif

        <div class="card-body d-flex flex-column justify-content-center align-items-center">
          @php $badge = match($a->status){ 'QC Pass'=>'bg-success','QC Checking'=>'bg-warning text-dark','Preorder'=>'bg-primary','On Machine'=>'bg-danger','Sample'=>'bg-secondary', default=>'bg-dark' }; @endphp
          <span class="badge {{ $badge }} mb-3"><i class="bi bi-circle-fill" style="font-size:6px"></i> {{ $a->status }}</span>
          <h6 class="fw-bold text-white">{{ $a->title }}</h6>
          <p class="small" style="color:#888;">{{ Str::limit($a->content, 80) }}</p>
          <div class="small p-2 rounded w-100 mt-auto" style="background:#111; border:1px solid #222; color:#aaa">
            <div><b class="text-white">Author:</b> {{ $a->author }}</div>
            <div><b class="text-white">Status:</b> {{ $a->status }}</div>
          </div>

          {{-- CRUD --}}
          <div class="d-flex gap-2 w-100 mt-3">
            <a href="{{ route('articles.show', $a->id) }}" class="btn btn-outline-danger btn-sm flex-fill">Detail</a>
            <a href="{{ route('articles.edit', $a->id) }}" class="btn btn-outline-warning btn-sm flex-fill">Edit</a>
            <form action="{{ route('articles.destroy', $a->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin hapus?')">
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