@extends('layouts.admin')

@section('title', 'Edit Zona Bahaya')

@section('content')
    <h1>Edit Zona Bahaya</h1>
    <p class="sub">{{ $zona->nama }}</p>
    <section class="adm-card">
        <form action="{{ route('admin.zona.update', $zona) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.zona._form', ['zona' => $zona])
        </form>
    </section>
@endsection
