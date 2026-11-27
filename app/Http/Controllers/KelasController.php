<?php

namespace App\Http\Controllers;

use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('major')->get();

        return view('kelas.index', compact('kelas'));
    }

    public function show(Kelas $kelas)
    {
        $kelas->load('major');

        return view('kelas.show', compact('kelas'));
    }
}
