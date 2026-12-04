@extends('layouts.admin')

@section('title', 'Kelola Titik Evakuasi')

@section('content')
    <h1>Kelola Titik Evakuasi</h1>
    <p class="sub">Kelola data titik evakuasi (TES/TEA) dan titik kumpul tsunami Bengkulu</p>

    <div class="note">
        ⚠️ Data TES/TEA masih berupa data simulasi. Titik kumpul bersumber dari Ado Galo dan dilindungi dari penghapusan tidak sengaja.
    </div>

    <section class="adm-card">
        <div class="adm-card-head">
            <h2>Daftar Titik Evakuasi</h2>
            <a class="btn" href="{{ route('admin.titik.create') }}">＋ Tambah Data</a>
        </div>

        <div class="tbl-wrap">
            <table class="adm">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Jenis</th>
                        <th>Kapasitas</th>
                        <th>Koordinat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($titik as $t)
                        @php
                            $editUrl = $t->kategori === 'Titik Kumpul' ? route('admin.kumpul.edit', $t->id) : route('admin.titik.edit', $t->id);
                            $delUrl = $t->kategori === 'Titik Kumpul' ? route('admin.kumpul.destroy', $t->id) : route('admin.titik.destroy', $t->id);
                            $cls = ['TES' => 'tes', 'TEA' => 'tea', 'Titik Kumpul' => 'kumpul'][$t->kategori];
                        @endphp
                        <tr>
                            <td>{{ ($titik->currentPage() - 1) * $titik->perPage() + $loop->iteration }}</td>
                            <td>
                                {{ $t->nama_lokasi }}
                                <span class="src">
                                    @if ($t->kategori === 'Titik Kumpul') Sumber: {{ $t->sumber }} @else Sumber: data simulasi · {{ $t->status }} @endif
                                </span>
                            </td>
                            <td><span class="tag {{ $cls }}">{{ $t->kategori }}</span></td>
                            <td>{{ $t->kapasitas === null ? 'Belum tersedia' : number_format($t->kapasitas, 0, ',', '.').' jiwa' }}</td>
                            <td style="white-space:nowrap">{{ number_format($t->latitude, 6, '.', '') }}, {{ number_format($t->longitude, 6, '.', '') }}</td>
                            <td>
                                <div class="acts">
                                    <a class="btn btn-sm" href="{{ route('peta', ['lihat' => $t->kunci]) }}">Lihat di Peta</a>
                                    <a class="btn btn-sm btn-ghost" href="{{ $editUrl }}">Edit</a>
                                    <button type="button" class="btn btn-sm btn-red"
                                        data-hapus="{{ $delUrl }}" data-nama="{{ $t->nama_lokasi }}" data-ketat="{{ $t->dilindungi ? 1 : 0 }}">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada data titik evakuasi atau titik kumpul di database.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('partials.admin.paginasi', ['p' => $titik])
    </section>

    <div class="back"><a class="btn" href="{{ route('admin.dashboard') }}">← Kembali</a></div>
@endsection
