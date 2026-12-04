
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:20px 24px;margin-bottom:44px;">
        <h1 style="color:#1d4ed8;">Dashboard Admin</h1>
        <p class="sub" style="margin-bottom:0;">Kelola informasi evakuasi tsunami Bengkulu</p>
    </div>

    <div class="dash">
        <div class="dcard">
            <div class="top">
                <div class="ico"><img src="{{ asset('Figma/ikon-lokasi.png') }}" alt="" style="width:34px;height:34px;object-fit:contain"></div>
                <div>
                    <h2>Kelola Titik Evakuasi</h2>
                    <p>Tambah, edit, dan hapus titik evakuasi pada peta</p>
                </div>
            </div>
            <div class="foot">
                <div class="stat">
                    <div><b>{{ $jumlahTes + $jumlahTea }}</b> titik evakuasi (TES {{ $jumlahTes }} · TEA {{ $jumlahTea }})</div>
                    <div><b>{{ $jumlahKumpul }}</b> titik kumpul</div>
                </div>
                <a class="go" href="{{ route('admin.titik.index') }}" aria-label="Kelola Titik Evakuasi">→</a>
            </div>
        </div>

        <div class="dcard">
            <div class="top">
                <div class="ico">🛣️</div>
                <div>
                    <h2>Kelola Jalur Evakuasi</h2>
                    <p>Tambah, edit, dan hapus jalur evakuasi pada peta</p>
                </div>
            </div>
            <div class="foot">
                <div class="stat"><b>{{ $jumlahJalur }}</b> jalur evakuasi</div>
                <a class="go" href="{{ route('admin.jalur.index') }}" aria-label="Kelola Jalur Evakuasi">→</a>
            </div>
        </div>

        <div class="dcard">
            <div class="top">
                <div class="ico"><img src="{{ asset('Figma/ikon-peringatan.png') }}" alt="" style="width:34px;height:34px;object-fit:contain"></div>
                <div>
                    <h2>Kelola Zona Bahaya</h2>
                    <p>Tambah, edit, dan hapus zona bahaya pada peta</p>
                </div>
            </div>
            <div class="foot">
                <div class="stat"><b>{{ $jumlahZona }}</b> zona bahaya</div>
                <a class="go" href="{{ route('admin.zona.index') }}" aria-label="Kelola Zona Bahaya">→</a>
            </div>
        </div>
    </div>
@endsection