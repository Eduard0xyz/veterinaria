<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->rol === 'veterinario') {
            return redirect()->route('veterinario.dashboard');
        }

        return redirect()->route('propietario.dashboard');
    }
}