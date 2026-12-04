@extends('layouts.admin')

@section('title', 'Kelola Zona Bahaya')

@section('content')
    <h1>Kelola Zona Bahaya</h1>
    <p class="sub">Kelola data zona bahaya tsunami Bengkulu</p>

    <div class="note">Zona bahaya dipakai sistem untuk menentukan apakah lokasi pengguna berisiko dan memilih titik evakuasi terdekat di luar zona.</div>

    <section class="adm-card">
        <div class="adm-card-head">
            <h2>Daftar Zona Bahaya</h2>
            <a class="btn" href="{{ route('admin.zona.create') }}">＋ Tambah Data</a>
        </div>

        <div class="tbl-wrap">
            <table class="adm">
                <thead>
                    <tr><th>No</th><th>Nama Zona</th><th>Tingkat Bahaya</th><th>Wilayah</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($zona as $z)
                        <tr>
                            <td>{{ ($zona->currentPage() - 1) * $zona->perPage() + $loop->iteration }}</td>
                            <td>{{ $z->nama }}<span class="src">Sumber: {{ $z->sumber }}</span></td>
                            <td><span class="tag t-{{ $z->tingkat }}">{{ $z->tingkat }}</span></td>
                            <td>{{ $z->wilayah }}</td>
                            <td>
                                <div class="acts">
                                    <a class="btn btn-sm" href="{{ route('peta', ['lihat' => 'zona-'.$z->id]) }}">Lihat di Peta</a>
                                    <a class="btn btn-sm btn-ghost" href="{{ route('admin.zona.edit', $z) }}">Edit</a>
                                    <button type="button" class="btn btn-sm btn-red" data-hapus="{{ route('admin.zona.destroy', $z) }}" data-nama="{{ $z->nama }}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Belum ada data zona bahaya.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.paginasi', ['p' => $zona])
    </section>

    <div class="back"><a class="btn" href="{{ route('admin.dashboard') }}">← Kembali</a></div>
@endsection
