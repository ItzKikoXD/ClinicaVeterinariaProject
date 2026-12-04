<?php

namespace App\Http\Controllers;

use App\Models\Especialidade;
use App\Models\Veterinario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VeterinarioController extends Controller
{
    public function index(Request $request): View
    {
        $query = Veterinario::with('especialidade');
        if ($request->filled('q')) $query->where(fn ($q) => $q->where('nome', 'like', '%'.$request->string('q').'%')->orWhere('biografia', 'like', '%'.$request->string('q').'%'));
        if ($request->filled('especialidade')) $query->where('especialidade_id', $request->integer('especialidade'));
        $ordem = $request->query('ordem') === 'desc' ? 'desc' : 'asc';
        return view('veterinarios.index', ['veterinarios' => $query->orderBy('nome', $ordem)->paginate(9)->withQueryString(), 'especialidades' => Especialidade::orderBy('nome')->get(), 'ordem' => $ordem]);
    }

    public function show(Veterinario $veterinario): View { return view('veterinarios.show', ['veterinario' => $veterinario->load('especialidade')]); }
    public function create(): View { return view('admin.veterinarios.form', ['veterinario' => new Veterinario(), 'especialidades' => Especialidade::orderBy('nome')->get()]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Veterinario::create($data);
        return redirect()->route('veterinarios.index')->with('success', 'Perfil do veterinário criado.');
    }

    public function edit(Veterinario $veterinario): View { return view('admin.veterinarios.form', ['veterinario' => $veterinario, 'especialidades' => Especialidade::orderBy('nome')->get()]); }

    public function update(Request $request, Veterinario $veterinario): RedirectResponse
    {
        $veterinario->update($this->validated($request));
        return redirect()->route('veterinarios.show', $veterinario)->with('success', 'Perfil atualizado.');
    }

    public function destroy(Veterinario $veterinario): RedirectResponse
    {
        $veterinario->delete();
        return redirect()->route('veterinarios.index')->with('success', 'Perfil eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'especialidade_id' => 'required|exists:especialidades,id',
            'nome' => 'required|string|min:3|max:120',
            'biografia' => 'required|string|min:20|max:3000',
            'email' => 'required|email|max:190',
            'telefone' => 'nullable|string|max:30',
            'imagem_url' => ['required', 'url', 'max:2048', 'regex:/^https:\/\//i'],
        ], [
            'nome.required' => 'Indique o nome do veterinário.', 'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'biografia.required' => 'Preencha a biografia.', 'biografia.min' => 'A biografia deve ter pelo menos 20 caracteres.',
            'imagem_url.required' => 'Adicione uma fotografia.', 'imagem_url.url' => 'Indique um URL válido para a imagem.', 'imagem_url.regex' => 'A imagem deve usar uma ligação HTTPS.', 'imagem_url.max' => 'O URL da imagem é demasiado longo.',
        ]);
    }
}
