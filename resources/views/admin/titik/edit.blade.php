@extends('layouts.admin')

@section('title', 'Edit Titik Evakuasi')

@php
    $kumpul = $titik instanceof \App\Models\TitikKumpul;
    $aksi = $kumpul ? route('admin.kumpul.update', $titik) : route('admin.titik.update', $titik);
@endphp

@section('content')
    <h1>Edit {{ $kumpul ? 'Titik Kumpul' : 'Titik Evakuasi' }}</h1>
    <p class="sub">{{ $titik->nama_lokasi }}</p>

    @if ($kumpul && $titik->dilindungi())
        <div class="note">Titik kumpul ini bersumber dari {{ $titik->sumber }}. Ubah nama/koordinat hanya jika sumbernya memang berubah.</div>
    @endif

    <section class="adm-card">
        <form action="{{ $aksi }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.titik._form', ['titik' => $titik, 'editing' => true])
        </form>
    </section>
@endsection
