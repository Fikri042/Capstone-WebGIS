@extends('layouts.admin')

@section('title', 'Kelola Jalur Evakuasi')

@section('content')
    <h1>Kelola Jalur Evakuasi</h1>
    <p class="sub">Kelola data jalur evakuasi tsunami Bengkulu</p>

    <section class="adm-card">
        <div class="adm-card-head">
            <h2>Daftar Jalur Evakuasi</h2>
            <a class="btn" href="{{ route('admin.jalur.create') }}">＋ Tambah Data</a>
        </div>

        <div class="tbl-wrap">
            <table class="adm">
                <thead>
                    <tr><th>No</th><th>Nama Jalur</th><th>Rute</th><th>Panjang (km)</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($jalur as $j)
                        <tr>
                            <td>{{ ($jalur->currentPage() - 1) * $jalur->perPage() + $loop->iteration }}</td>
                            <td>{{ $j->nama }}<span class="src">Sumber: {{ $j->sumber }}</span></td>
                            <td style="font-size:12px">{{ $j->ringkasanRute() }}</td>
                            <td>{{ number_format($j->panjang_km, 2, ',', '.') }}</td>
                            <td>
                                <div class="acts">
                                    <a class="btn btn-sm" href="{{ route('peta', ['lihat' => 'jalur-'.$j->id]) }}">Lihat di Peta</a>
                                    <a class="btn btn-sm btn-ghost" href="{{ route('admin.jalur.edit', $j) }}">Edit</a>
                                    <button type="button" class="btn btn-sm btn-red" data-hapus="{{ route('admin.jalur.destroy', $j) }}" data-nama="{{ $j->nama }}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Belum ada data jalur evakuasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.paginasi', ['p' => $jalur])
    </section>

    <div class="back"><a class="btn" href="{{ route('admin.dashboard') }}">← Kembali</a></div>
@endsection
