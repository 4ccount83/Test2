<?php

namespace App\Http\Controllers;

class MuridController extends Controller
{
    public function dashboard()
    {
        return view('murid.dashboard');
    }
}