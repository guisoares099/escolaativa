<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Mostra o formulário de "Esqueci-me da password".
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Processa o pedido de recuperação.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // 1. Verifica se o utilizador existe na base de dados
        $user = User::where('email', $request->email)->first();

        // 2. Se NÃO existir, enviamos um email fictício (Apenas para testares no Mailtrap)
        if (!$user) {
            Mail::raw("Olá!\n\nRecebemos um pedido de recuperação de palavra-passe para este email, mas ele não está registado no sistema EscolaAtiva.\n\nSe foste tu, por favor regista-te primeiro no site.", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Tentativa de recuperação de password - EscolaAtiva');
            });

            // Retorna a mesma mensagem de sucesso para não revelar que o email não existe
            return back()->with('status', 'Se o email estiver registado, receberás um link de recuperação em breve.');
        }

        // 3. Se o utilizador existir, envia o link de reset normal
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', 'Enviamos o link de recuperação para o teu email!')
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}