@extends('layouts.app')

@section('content')
<style>
  .about-wrap{ max-width: 750px; margin: 0 auto; padding: 40px 20px; }
  .about-title{ color: #fff; font-size: 38px; font-weight: 800; margin-bottom: 20px; }
  .about-card{ background: #4a4a4a; background: linear-gradient(180deg,#4a4a4a,#6e6e6e); border-radius: 16px; padding: 30px; color: #fff; }
  .about-card h2{ font-size: 26px; font-weight: 800; margin: 0 0 5px; text-transform: uppercase; }
  .about-card .sub{ color: #ddd; font-size: 18px; margin-bottom: 25px; }
  .about-card p{ color: #fff; font-size: 17px; line-height: 1.6; margin: 8px 0; }
  .about-card .label{ color: #eee; }
  .btn-edit{ display: inline-block; margin-top: 20px; background: #ff3d00; color: #fff; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 700; }
</style>

<div class="about-wrap">
  <h1 class="about-title">About</h1>

  @auth
    @if($profile)
      <div class="text-end mb-3">
        <a href="{{ route('admin.company-profiles.edit', $profile->id) }}" class="btn-edit">Edit Profil Perusahaan</a>
      </div>
    @endif
  @endauth

  @if($profile)
    <div class="about-card">
      <h2>{{ $profile->nama_perusahaan }}</h2>
      <div class="sub">Sablon & Print</div>

      @if($profile->deskripsi)
        <p>{{ $profile->deskripsi }}</p>
      @else
        <p>PT XIN LIANG INDONESIA adalah perusahaan yang bergerak di bidang sablon & print. Kami melayani berbagai kebutuhan cetak dengan kualitas terbaik.</p>
      @endif

      <br>
      @if($profile->alamat)
        <p><span class="label">📍</span> {{ $profile->alamat }}</p>
      @endif
    </div>
  @else
    <div class="about-card">
      <p>Profil perusahaan belum ada.</p>
    </div>
  @endif
</div>
@endsection