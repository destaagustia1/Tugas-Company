@extends('layouts.admin')
@section('title','Admin Dashboard')
@section('content')
<h2 class="mb-1">Admin Dashboard</h2>
<p>Welcome to the admin dashboard!</p>

<div class="row mt-4">
  <div class="col-md-3"><div class="card text-center p-3"><h3>{{ $totalProducts ?? 0 }}</h3><p class="mb-0">Total Product</p><a href="{{ route('products.index') }}" class="btn btn-sm btn-primary mt-2">Lihat Data</a></div></div>
  <div class="col-md-3"><div class="card text-center p-3"><h3>{{ $totalArticles ?? 0 }}</h3><p class="mb-0">Total Artikel</p><a href="{{ route('articles.index') }}" class="btn btn-sm btn-primary mt-2">Lihat Data</a></div></div>
  <div class="col-md-3"><div class="card text-center p-3"><h3>{{ $totalGalleries ?? 0 }}</h3><p class="mb-0">Total Galeri</p><a href="{{ route('galleries.index') }}" class="btn btn-sm btn-primary mt-2">Lihat Data</a></div></div>
  <div class="col-md-3"><div class="card text-center p-3"><h3>PDF</h3><p class="mb-0">Laporan Product</p><a href="{{ route('admin.products.pdf') }}" target="_blank" class="btn btn-sm btn-danger mt-2">📄 Download PDF</a></div></div>
</div>

<div class="card mt-4">
  <div class="card-header d-flex justify-content-between"><b>Data Product Terbaru</b><a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Tambah Product</a></div>
  <div class="card-body p-0">
    <table class="table table-bordered m-0">
      <thead><tr><th>No</th><th>Title</th><th>Description</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($latestProducts ?? [] as $i => $p)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $p->title }}</td>
          <td>{{ \Illuminate\Support\Str::limit($p->description, 50) }}</td>
          <td><span class="badge bg-success">{{ $p->status }}</span></td>
          <td><a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>
        </tr>
        @empty <tr><td colspan="5" class="text-center">Belum ada data</td></tr> @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection