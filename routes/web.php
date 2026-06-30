<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/home', 'home');
Route::view('/admin/login', 'admin.login');
Route::view('/admin/dashboard', 'admin.dashboard');
Route::view('/admin/dataumkm', 'admin.dataumkm');
Route::view('/admin/kelolaumkm', 'admin.kelolaumkm');
Route::view('/admin/datawisata', 'admin.datawisata');
Route::view('/admin/kelolawisata', 'admin.kelolawisata');
Route::view('/admin/databerita', 'admin.databerita');
Route::view('/admin/kelolaberita', 'admin.kelolaberita');
Route::view('/admin/prodes', 'admin.prodes');
Route::view('/admin/tambahuser', 'admin.tambahuser');