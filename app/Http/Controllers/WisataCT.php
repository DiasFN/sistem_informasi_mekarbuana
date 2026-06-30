<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function index()
    {
        return view('admin.datawisata');
    }

    public function kelola()
    {
        return view('admin.kelolawisata');
    }
}