@extends('layouts.admin')

@section('title', 'Edit Jalur Evakuasi')

@section('content')
    <h1>Edit Jalur Evakuasi</h1>
    <p class="sub">{{ $jalur->nama }}</p>
    <section class="adm-card">
        <form action="{{ route('admin.jalur.update', $jalur) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.jalur._form', ['jalur' => $jalur])
        </form>
    </section>
@endsection
