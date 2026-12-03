<?php

namespace App\Http\Controllers;

use App\Models\Especialidade;
use App\Models\PedidoConsulta;
use App\Models\Veterinario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PedidoConsultaController extends Controller
{
    public function create(): View
    {
        return view('consultas.create', [
            'especialidades' => Especialidade::orderBy('nome')->get(),
            'veterinarios' => Veterinario::with('especialidade')->orderBy('nome')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nome_tutor' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:190',
            'telefone' => 'required|string|min:6|max:30',
            'nome_animal' => 'required|string|min:1|max:100',
            'tipo_animal' => ['required', Rule::in(['Cão', 'Gato', 'Outro'])],
            'especialidade_id' => 'required|exists:especialidades,id',
            'veterinario_id' => [
                'nullable',
                Rule::exists('veterinarios', 'id')->where('especialidade_id', $request->input('especialidade_id')),
            ],
            'data_preferida' => 'required|date_format:Y-m-d|after_or_equal:today',
            'hora_preferida' => 'required|date_format:H:i',
            'mensagem' => 'nullable|string|max:1500',
        ], [
            'nome_tutor.required' => 'Indica o teu nome.',
            'email.email' => 'Indica um endereço de email válido.',
            'telefone.required' => 'Indica um número de telefone para contacto.',
            'nome_animal.required' => 'Indica o nome do animal.',
            'especialidade_id.required' => 'Escolhe uma especialidade.',
            'veterinario_id.exists' => 'Escolhe um veterinário da especialidade selecionada.',
            'data_preferida.after_or_equal' => 'A data pretendida não pode ser anterior a hoje.',
        ]);

        $data['user_id'] = $request->user()->id;
        $data['estado'] = 'pendente';
        PedidoConsulta::create($data);

        return redirect()->route('area.consultas.mine')->with('success', 'Pedido registado. A clínica entrará em contacto para confirmar a consulta.');
    }

    public function myRequests(): View
    {
        return view('area.consultas.mine', [
            'pedidos' => PedidoConsulta::with(['especialidade', 'veterinario'])
                ->where('user_id', auth()->id())
                ->orderByDesc('created_at')
                ->paginate(10),
        ]);
    }

    public function cancelMine(Request $request, PedidoConsulta $pedidoConsulta): RedirectResponse
    {
        abort_unless((int) $pedidoConsulta->user_id === (int) $request->user()->id, 404);

        if ($pedidoConsulta->estado !== 'pendente') {
            return back()->with('error', 'Só podes cancelar pedidos que ainda estejam pendentes.');
        }

        $pedidoConsulta->update(['estado' => 'cancelado']);

        return back()->with('success', 'Pedido de consulta cancelado.');
    }

    public function index(): View
    {
        return view('area.consultas.index', [
            'pedidos' => PedidoConsulta::with(['especialidade', 'veterinario'])
                ->orderByRaw("CASE estado WHEN 'pendente' THEN 0 WHEN 'confirmado' THEN 1 ELSE 2 END")
                ->orderBy('data_preferida')
                ->paginate(12),
        ]);
    }

    public function updateStatus(Request $request, PedidoConsulta $pedidoConsulta): RedirectResponse
    {
        $data = $request->validate([
            'estado' => ['required', Rule::in(['pendente', 'confirmado', 'cancelado'])],
        ], [
            'estado.required' => 'Escolhe o estado do pedido.',
        ]);

        $pedidoConsulta->update($data);

        return back()->with('success', 'Estado do pedido atualizado.');
    }

    public function destroy(PedidoConsulta $pedidoConsulta): RedirectResponse
    {
        $pedidoConsulta->delete();

        return back()->with('success', 'Pedido eliminado.');
    }
}
