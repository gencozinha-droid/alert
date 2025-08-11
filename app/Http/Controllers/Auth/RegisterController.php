<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            Log::info('Iniciando cadastro de usuário', ['email' => $request->email]);
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => ['required', 'confirmed', Password::defaults()],
                'role' => 'required|in:vereador,assessor,coordenador',
            ], [
                'name.required' => 'O nome é obrigatório.',
                'email.required' => 'O e-mail é obrigatório.',
                'email.email' => 'Digite um e-mail válido.',
                'email.unique' => 'Este e-mail já está cadastrado.',
                'password.required' => 'A senha é obrigatória.',
                'password.confirmed' => 'As senhas não coincidem.',
                'role.required' => 'O tipo de usuário é obrigatório.',
                'role.in' => 'Tipo de usuário inválido.',
            ]);

            Log::info('Validação passou, criando usuário');

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ];

            Log::info('Dados do usuário preparados', ['email' => $userData['email'], 'role' => $userData['role']]);

            $user = User::create($userData);

            Log::info('Usuário criado com sucesso', ['id' => $user->id]);

            Auth::login($user);

            Log::info('Usuário logado com sucesso');

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Usuário cadastrado com sucesso!',
                    'redirect' => route('dashboard')
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Usuário cadastrado com sucesso!');

        } catch (\Exception $e) {
            Log::error('Erro ao cadastrar usuário', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao processar cadastro: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors([
                'email' => 'Erro ao processar cadastro. Tente novamente.'
            ])->withInput($request->except('password', 'password_confirmation'));
        }
    }
} 