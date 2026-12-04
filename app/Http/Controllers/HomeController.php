<?php

namespace App\Http\Controllers;

use App\Models\Especialidade;
use App\Models\Veterinario;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'especialidades' => Especialidade::withCount('veterinarios')->orderBy('nome')->take(6)->get(),
            'veterinarios' => Veterinario::with('especialidade')->latest()->take(3)->get(),
        ]);
    }
}
