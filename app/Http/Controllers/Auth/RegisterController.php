<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    // Define para onde o utilizador vai depois de se registar
    protected $redirectTo = '/profile';

    /**
     * Mostra o formulário de registo.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Processa o registo do utilizador.
     */
    public function register(Request $request)
    {
        // 1. Validar os dados
        $this->validator($request->all())->validate();

        // 2. Criar o utilizador na base de dados
        $user = $this->create($request->all());

        // 3. Disparar evento de registo (opcional)
        event(new Registered($user));

        // 4. Fazer Login automático
        Auth::login($user);

        // 5. Redirecionar para o perfil
        return redirect($this->redirectTo);
    }

    /**
     * Define as regras de validação.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Cria a nova instância de User.
     * NOTA: Usamos chaves em minúsculas para bater certo com o PostgreSQL.
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            
            // Valores obrigatórios (em minúsculas):
            'reputation' => 0,
            'isadmin' => false,
            'isblocked' => false,
            'profilepicture' => null,
        ]);
    }
}