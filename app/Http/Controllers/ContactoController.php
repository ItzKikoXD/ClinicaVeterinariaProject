<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactoController extends Controller
{
    public function index(): View { return view('contactos.index'); }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate(['nome' => 'required|string|min:2|max:100', 'email' => 'required|email|max:190', 'mensagem' => 'required|string|min:10|max:3000'], ['nome.required' => 'Indique o seu nome.', 'email.email' => 'Indique um email válido.', 'mensagem.min' => 'A mensagem deve ter pelo menos 10 caracteres.']);
        Mail::raw("Nome: {$data['nome']}\nEmail: {$data['email']}\n\n{$data['mensagem']}", function ($mail) use ($data) { $mail->to(config('mail.from.address'))->replyTo($data['email'], $data['nome'])->subject('Mensagem do site VetCare'); });
        return back()->with('success', 'Mensagem enviada. Obrigado pelo contacto.');
    }
}
