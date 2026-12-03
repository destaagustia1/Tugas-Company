@extends('layouts.app')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card" style="background:#151515; border:1px solid #222">
        <div class="card-header text-white fw-bold">Edit Profil Perusahaan</div>
        <div class="card-body">
          <form action="{{ route('admin.company-profiles.update', $company_profile->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
              <label class="form-label text-white">Nama Perusahaan</label>
              <input type="text" name="nama_perusahaan" class="form-control bg-dark text-white" value="{{ old('nama_perusahaan', $company_profile->nama_perusahaan) }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Deskripsi</label>
              <textarea name="deskripsi" class="form-control bg-dark text-white" rows="4">{{ old('deskripsi', $company_profile->deskripsi) }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label text-white">Alamat</label>
              <textarea name="alamat" class="form-control bg-dark text-white" rows="2">{{ old('alamat', $company_profile->alamat) }}</textarea>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-danger">Update Profil</button>
              <a href="{{ route('about') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection