@extends('layouts.admin')

@section('title', 'Tambah Jalur Evakuasi')

@section('content')
    <h1>Tambah Jalur Evakuasi</h1>
    <p class="sub">Gambar jalur langsung di peta atau tempel GeoJSON</p>
    <section class="adm-card">
        <form action="{{ route('admin.jalur.store') }}" method="POST">
            @csrf
            @include('admin.jalur._form', ['jalur' => null])
        </form>
    </section>
@endsection
