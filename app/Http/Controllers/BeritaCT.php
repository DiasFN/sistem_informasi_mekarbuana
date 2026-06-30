<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        return view('admin.databerita');
    }

    public function kelola()
    {
        return view('admin.kelolaberita');
    }
}