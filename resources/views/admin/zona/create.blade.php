@extends('layouts.admin')

@section('title', 'Tambah Zona Bahaya')

@section('content')
    <h1>Tambah Zona Bahaya</h1>
    <p class="sub">Gambar batas zona di peta atau tempel GeoJSON Polygon</p>
    <section class="adm-card">
        <form action="{{ route('admin.zona.store') }}" method="POST">
            @csrf
            @include('admin.zona._form', ['zona' => null])
        </form>
    </section>
@endsection
