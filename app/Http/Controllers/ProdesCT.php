<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdesController extends Controller
{
    public function index()
    {
        return view('admin.prodes');
    }
}