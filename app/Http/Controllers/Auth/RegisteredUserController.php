<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View { return view('auth.register'); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|min:2|max:100', 'email' => 'required|string|email|max:190|unique:users,email', 'password' => 'required|string|min:8|confirmed'], ['name.required' => 'Indique o seu nome.', 'email.unique' => 'Este email já está registado.', 'password.min' => 'A palavra-passe deve ter pelo menos 8 caracteres.', 'password.confirmed' => 'As palavras-passe não coincidem.']);
        $user = User::create($data); // O papel não vem do formulário: novos registos são sempre utilizadores.
        event(new Registered($user));
        Auth::login($user);
        return redirect()->route('area.dashboard');
    }
}
