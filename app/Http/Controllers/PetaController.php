<?php

namespace App\Http\Controllers;

use App\Services\EvakuasiTerdekat;

class PetaController extends Controller
{
    public function index(EvakuasiTerdekat $terdekat)
    {
        return view('peta', ['tujuan' => $terdekat->semuaTujuan()]);
    }
}
