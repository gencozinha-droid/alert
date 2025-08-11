<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinancaController extends Controller
{
    public function index()
    {
        // Aqui você pode adicionar a lógica para prestação de contas
        // Por enquanto, vamos apenas retornar uma view básica
        
        $dados = [
            'receitas' => 0,
            'despesas' => 0,
            'saldo' => 0,
            'periodo' => now()->format('Y-m'),
        ];

        return view('financas.index', compact('dados'));
    }

    public function create()
    {
        return view('financas.create');
    }

    public function store(Request $request)
    {
        // Lógica para salvar dados financeiros
        return redirect()->route('financas.index')
            ->with('success', 'Dados financeiros salvos com sucesso!');
    }

    public function show($id)
    {
        return view('financas.show');
    }

    public function edit($id)
    {
        return view('financas.edit');
    }

    public function update(Request $request, $id)
    {
        // Lógica para atualizar dados financeiros
        return redirect()->route('financas.index')
            ->with('success', 'Dados financeiros atualizados com sucesso!');
    }

    public function destroy($id)
    {
        // Lógica para excluir dados financeiros
        return redirect()->route('financas.index')
            ->with('success', 'Dados financeiros excluídos com sucesso!');
    }
} 