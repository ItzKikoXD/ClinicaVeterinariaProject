<?php

namespace App\Http\Controllers;

use App\Models\Especialidade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EspecialidadeController extends Controller
{
    public function index(): View
    {
        return view('especialidades.index', ['especialidades' => Especialidade::withCount('veterinarios')->orderBy('nome')->paginate(9)]);
    }

    public function show(Especialidade $especialidade): View
    {
        return view('especialidades.show', ['especialidade' => $especialidade->load(['veterinarios.especialidade'])]);
    }

    public function create(): View { return view('admin.especialidades.form', ['especialidade' => new Especialidade()]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['nome' => 'required|string|min:3|max:100|unique:especialidades,nome', 'descricao' => 'required|string|min:10|max:2000'], ['nome.required' => 'Indique o nome da especialidade.', 'nome.min' => 'O nome deve ter pelo menos 3 caracteres.', 'descricao.required' => 'Descreva esta especialidade.', 'descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.']);
        Especialidade::create($data);
        return redirect()->route('especialidades.index')->with('success', 'Especialidade criada com sucesso.');
    }

    public function edit(Especialidade $especialidade): View { return view('admin.especialidades.form', compact('especialidade')); }

    public function update(Request $request, Especialidade $especialidade): RedirectResponse
    {
        $data = $request->validate(['nome' => 'required|string|min:3|max:100|unique:especialidades,nome,'.$especialidade->id, 'descricao' => 'required|string|min:10|max:2000'], ['nome.required' => 'Indique o nome da especialidade.', 'nome.min' => 'O nome deve ter pelo menos 3 caracteres.', 'descricao.required' => 'Descreva esta especialidade.', 'descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.']);
        $especialidade->update($data);
        return redirect()->route('especialidades.index')->with('success', 'Especialidade atualizada.');
    }

    public function destroy(Especialidade $especialidade): RedirectResponse
    {
        if ($especialidade->veterinarios()->exists() || $especialidade->pedidosConsulta()->exists()) {
            return back()->with('error', 'Transfira ou remova primeiro os veterinários e pedidos de consulta desta especialidade.');
        }
        $especialidade->delete();
        return redirect()->route('especialidades.index')->with('success', 'Especialidade eliminada.');
    }
}
