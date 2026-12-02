<?php

namespace App\Http\Controllers;

use App\Models\PeriodePemilihan;

class HomeController extends Controller
{
    public function index()
    {
        $periode = PeriodePemilihan::getAktif();

        return view('welcome', compact('periode'));
    }
}
