@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-white m-0">Products <span class="text-danger">PT XIN LIANG INDONESIA</span> <small class="text-secondary fs-6">({{ count($products) }} Data)</small></h3>
    <span class="badge bg-dark border border-secondary"><i class="bi bi-database"></i> Table: products</span>
  </div>

  <div class="row g-4">
    @foreach($products as $p)
    <div class="col-md-6 col-lg-4 col-xl-3">
      <div class="card card-product h-100" style="background:#151515; border:1px solid #222">
        <div class="img-product" style="background:#0f0f0f; border-bottom:1px solid #222; color:#dc3545; font-weight:800; height:180px; display:flex; align-items:center; justify-content:center; flex-direction:column">
          <i class="bi bi-image fs-2"></i>
          <small class="mt-1">{{ strtoupper($p->image) }}</small>
          <b class="text-white small mt-1">{{ $p->title }}</b>
        </div>
        <div class="card-body">
          @php $badge = match($p->status){ 'QC Pass'=>'bg-success','QC Checking'=>'bg-warning text-dark','Preeorder'=>'bg-primary','On Machine'=>'bg-danger','Sample'=>'bg-secondary', default=>'bg-dark' }; @endphp
          <span class="badge {{ $badge }} mb-2" style="box-shadow:0 0 10px rgba(0,0,0,0.5)"><i class="bi bi-circle-fill" style="font-size:6px"></i> {{ $p->status }}</span>
          <h6 class="fw-bold text-white">{{ $p->title }}</h6>
          <p class="small" style="color:#888; min-height:40px">{{ $p->description }}</p>
          <div class="small p-2 rounded" style="background:#111; border:1px solid #222; color:#aaa">
            <div><b class="text-white">Teknologi:</b> {{ $p->teknologi }}</div>
            <div><b class="text-white">Material:</b> {{ $p->material }}</div>
            <div><b class="text-white">Color:</b> {{ $p->color }}</div>
          </div>
          <a href="{{ route('products.show', $p->id) }}" class="btn btn-outline-danger btn-sm w-100 mt-3">Detail Production</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection