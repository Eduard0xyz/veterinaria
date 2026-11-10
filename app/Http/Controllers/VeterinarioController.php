<?php

namespace App\Http\Controllers;

class VeterinarioController extends Controller
{
    public function dashboard()
    {
        return view('veterinario.dashboard');
    }
}