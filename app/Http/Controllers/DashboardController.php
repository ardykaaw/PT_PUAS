<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function bos()
    {
        return view('dashboard.bos');
    }

    public function karyawan()
    {
        $user = Auth::user();
        $nama_gudang = optional($user->gudang)->nama;
        return view('dashboard.karyawan', compact('nama_gudang'));
    }
}
