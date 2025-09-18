<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon;

class RegisteredUserController extends Controller
{
    /**
     * Exibe a página de registro.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Processa o registro de um novo usuário.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validação dos dados do formulário
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'cpf' => ['required', 'string', 'max:14', 'unique:users,cpf'],
            'datanascimento' => ['required', 'date'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'endereco' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:15'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'historicomedico' => ['nullable', 'string'],
        ]);

        // Calcula a idade a partir da data de nascimento
        $idade = Carbon::parse($validatedData['datanascimento'])->age;

        // Cria o usuário no banco de dados
        $user = User::create([
            'name' => $validatedData['name'],
            'cpf' => $validatedData['cpf'],
            'datanascimento' => $validatedData['datanascimento'],
            'email' => $validatedData['email'],
            'endereco' => $validatedData['endereco'],
            'telefone' => $validatedData['telefone'],
            'idade' => $idade,
            'historicomedico' => $validatedData['historicomedico'] ?? null,
            'password' => Hash::make($validatedData['password']),
        ]);

        // Dispara o evento de usuário registrado
        event(new Registered($user));

        // Faz login automaticamente
        Auth::login($user);

        // Redireciona para o dashboard
        return redirect()->route('dashboard');
    }
}
