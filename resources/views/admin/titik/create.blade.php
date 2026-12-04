@extends('layouts.admin')

@section('title', 'Tambah Titik Evakuasi')

@section('content')
    <h1>Tambah Titik Evakuasi</h1>
    <p class="sub">Tambahkan TES, TEA, atau titik kumpul baru</p>

    <div class="note">⚠️ Data TES/TEA yang dimasukkan dianggap data simulasi sampai diverifikasi instansi berwenang.</div>

    <section class="adm-card">
        <form action="{{ route('admin.titik.store') }}" method="POST">
            @csrf
            @include('admin.titik._form', ['titik' => null, 'editing' => false])
        </form>
    </section>
@endsection
