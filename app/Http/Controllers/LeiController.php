<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class LeiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('leis.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('leis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Implementar lógica de criação
        return redirect()->route('leis.index')
            ->with('success', 'Lei criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        return view('leis.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        return view('leis.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Implementar lógica de atualização
        return redirect()->route('leis.index')
            ->with('success', 'Lei atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Implementar lógica de exclusão
        return redirect()->route('leis.index')
            ->with('success', 'Lei excluída com sucesso!');
    }
} 