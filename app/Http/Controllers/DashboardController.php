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
        $dados = [
            'totalVeterinarios' => Veterinario::count(),
            'totalEspecialidades' => Especialidade::count(),
        ];

        if (auth()->user()->role === 'admin') {
            $dados['pedidosPendentes'] = PedidoConsulta::where('estado', 'pendente')->count();
        } else {
            $dados['pedidosUtilizador'] = PedidoConsulta::where('user_id', auth()->id())->count();
        }

        return view('area.dashboard', $dados);
    }
}
