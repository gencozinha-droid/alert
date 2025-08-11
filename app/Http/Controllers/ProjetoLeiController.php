<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjetoLeiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('projetos-lei.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('projetos-lei.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Implementar lógica de criação
        return redirect()->route('projetos-lei.index')
            ->with('success', 'Projeto de lei criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        return view('projetos-lei.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        return view('projetos-lei.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Implementar lógica de atualização
        return redirect()->route('projetos-lei.index')
            ->with('success', 'Projeto de lei atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Implementar lógica de exclusão
        return redirect()->route('projetos-lei.index')
            ->with('success', 'Projeto de lei excluído com sucesso!');
    }
} 