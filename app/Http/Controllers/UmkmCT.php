<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index()
    {
        return view('admin.dataumkm');
    }

    public function kelola()
    {
        return view('admin.kelolaumkm');
    }
}