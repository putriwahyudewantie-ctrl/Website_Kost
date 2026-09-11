<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KostController extends Controller
{
    /**
     * Menampilkan Landing Page KostGo (referensi gaya ResikGo)
     */
    public function landing()
    {
        return view('landing');
    }

    /**
     * Menampilkan Dashboard & POS Kasir Kost
     */
    public function dashboard()
    {
        return view('dashboard');
    }
}
