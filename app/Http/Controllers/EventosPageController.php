<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventosPageController extends Controller
{
    /**
     * Muestra la página principal del módulo de eventos.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('eventos.index');
    }
    
    /**
     * Display the eventos dashboard.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function dashboard()
    {
        return view('eventos.dashboard');
    }
}
