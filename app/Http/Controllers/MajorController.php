<?php

namespace App\Http\Controllers;

use App\Models\Major;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::with('classes')->get();

        return view('majors.index', compact('majors'));
    }

    public function show(Major $major)
    {
        $major->load('classes');

        return view('majors.show', compact('major'));
    }
}
