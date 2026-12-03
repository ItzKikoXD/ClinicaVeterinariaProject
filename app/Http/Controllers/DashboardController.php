<?php

namespace App\Http\Controllers;

use App\Models\Especialidade;
use App\Models\PedidoConsulta;
use App\Models\Veterinario;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('area.dashboard', [
            'totalVeterinarios' => Veterinario::count(),
            'totalEspecialidades' => Especialidade::count(),
            'pedidosPendentes' => PedidoConsulta::where('estado', 'pendente')->count(),
        ]);
    }
}
