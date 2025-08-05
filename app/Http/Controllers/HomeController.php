<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Propiedad;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->tipo === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Mostrar propiedades públicas normalmente
        $propiedades = Propiedad::all(); 
        return view('home', compact('propiedades'));
    }
}