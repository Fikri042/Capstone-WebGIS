<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JalurEvakuasi;
use App\Models\TitikEvakuasi;
use App\Models\TitikKumpul;
use App\Models\ZonaBahaya;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahTes' => TitikEvakuasi::where('kategori', 'TES')->count(),
            'jumlahTea' => TitikEvakuasi::where('kategori', 'TEA')->count(),
            'jumlahKumpul' => TitikKumpul::count(),
            'jumlahJalur' => JalurEvakuasi::count(),
            'jumlahZona' => ZonaBahaya::count(),
        ]);
    }
}
