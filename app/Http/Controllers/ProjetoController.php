<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use App\Models\Apoiador;
use App\Models\Bairro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjetoController extends Controller
{
    public function index(Request $request)
    {
        $query = Projeto::with(['apoiador', 'user']);

        // Filtros
        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }

        if ($request->filled('status')) {
            $query->porStatus($request->status);
        }

        if ($request->filled('bairro')) {
            $query->porBairro($request->bairro);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%")
                  ->orWhere('bairro', 'like', "%{$search}%");
            });
        }

        $projetos = $query->latest()->paginate(12);

        // Estatísticas
        $estatisticas = [
            'total' => Projeto::count(),
            'obras' => Projeto::porTipo('obra')->count(),
            'reclamacoes' => Projeto::porTipo('reclamacao')->count(),
            'impedimentos' => Projeto::porTipo('impedimento')->count(),
            'solicitacoes' => Projeto::porTipo('solicitacao')->count(),
            'entregas' => Projeto::porTipo('entrega')->count(),
            'urgentes' => Projeto::urgentes()->count(),
            'em_andamento' => Projeto::emAndamento()->count(),
            'concluidos' => Projeto::concluidos()->count(),
        ];

        // Dados para filtros
        $tipos = [
            'obra' => 'Obra',
            'impedimento' => 'Impedimento', 
            'reclamacao' => 'Reclamação',
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_analise' => 'Em Análise',
            'aprovado' => 'Aprovado',
            'recusado' => 'Recusado',
            'em_andamento' => 'Em Andamento',
            'resolvido' => 'Resolvido',
            'cancelado' => 'Cancelado'
        ];

        $bairros = Bairro::orderBy('nome')->pluck('nome', 'nome')->toArray();

        return view('projetos.index', compact('projetos', 'estatisticas', 'tipos', 'status', 'bairros'));
    }

    public function create()
    {
        $tipos = [
            'obra' => 'Obra',
            'impedimento' => 'Impedimento',
            'reclamacao' => 'Reclamação', 
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_analise' => 'Em Análise',
            'aprovado' => 'Aprovado',
            'recusado' => 'Recusado',
            'em_andamento' => 'Em Andamento',
            'resolvido' => 'Resolvido',
            'cancelado' => 'Cancelado'
        ];

        $apoiadores = Apoiador::orderBy('nome')->get();
        $bairros = Bairro::orderBy('nome')->get();

        return view('projetos.create', compact('tipos', 'status', 'apoiadores', 'bairros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:obra,impedimento,reclamacao,solicitacao,entrega',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'bairro' => 'nullable|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:pendente,em_analise,aprovado,recusado,em_andamento,resolvido,cancelado',
            'responsavel' => 'nullable|string|max:255',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'data_agendamento' => 'nullable|date',
            'orcamento' => 'nullable|numeric|min:0',
            'percentual_conclusao' => 'nullable|integer|min:0|max:100',
            'pontuacao' => 'nullable|integer|min:1|max:5',
            'apoiador_id' => 'nullable|exists:apoiadores,id',
            'tags' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        
        // Processar tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        // Processar anexos
        if ($request->hasFile('anexos')) {
            $anexos = [];
            foreach ($request->file('anexos') as $file) {
                $path = $file->store('projetos/anexos', 'public');
                $anexos[] = $path;
            }
            $data['anexos'] = $anexos;
        }

        $projeto = Projeto::create($data);

        return redirect()->route('projetos.show', $projeto)
                        ->with('success', 'Projeto criado com sucesso!');
    }

    public function show(Projeto $projeto)
    {
        $projeto->load(['apoiador', 'user']);
        
        // Projetos relacionados (mesmo bairro ou tipo)
        $projetosRelacionados = Projeto::where('id', '!=', $projeto->id)
                                      ->where(function($query) use ($projeto) {
                                          $query->where('bairro', $projeto->bairro)
                                                ->orWhere('tipo', $projeto->tipo);
                                      })
                                      ->with(['apoiador', 'user'])
                                      ->latest()
                                      ->limit(5)
                                      ->get();

        return view('projetos.show', compact('projeto', 'projetosRelacionados'));
    }

    public function edit(Projeto $projeto)
    {
        $tipos = [
            'obra' => 'Obra',
            'impedimento' => 'Impedimento',
            'reclamacao' => 'Reclamação',
            'solicitacao' => 'Solicitação',
            'entrega' => 'Entrega'
        ];

        $status = [
            'pendente' => 'Pendente',
            'em_analise' => 'Em Análise',
            'aprovado' => 'Aprovado',
            'recusado' => 'Recusado',
            'em_andamento' => 'Em Andamento',
            'resolvido' => 'Resolvido',
            'cancelado' => 'Cancelado'
        ];

        $apoiadores = Apoiador::orderBy('nome')->get();
        $bairros = Bairro::orderBy('nome')->get();

        return view('projetos.edit', compact('projeto', 'tipos', 'status', 'apoiadores', 'bairros'));
    }

    public function update(Request $request, Projeto $projeto)
    {
        $request->validate([
            'tipo' => 'required|in:obra,impedimento,reclamacao,solicitacao,entrega',
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'bairro' => 'nullable|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'required|in:pendente,em_analise,aprovado,recusado,em_andamento,resolvido,cancelado',
            'responsavel' => 'nullable|string|max:255',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'data_agendamento' => 'nullable|date',
            'orcamento' => 'nullable|numeric|min:0',
            'percentual_conclusao' => 'nullable|integer|min:0|max:100',
            'pontuacao' => 'nullable|integer|min:1|max:5',
            'apoiador_id' => 'nullable|exists:apoiadores,id',
            'tags' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Processar tags
        if ($request->filled('tags')) {
            $data['tags'] = array_map('trim', explode(',', $request->tags));
        }

        // Processar novos anexos
        if ($request->hasFile('anexos')) {
            $anexos = $projeto->anexos ?? [];
            foreach ($request->file('anexos') as $file) {
                $path = $file->store('projetos/anexos', 'public');
                $anexos[] = $path;
            }
            $data['anexos'] = $anexos;
        }

        $projeto->update($data);

        return redirect()->route('projetos.show', $projeto)
                        ->with('success', 'Projeto atualizado com sucesso!');
    }

    public function destroy(Projeto $projeto)
    {
        // Remover anexos
        if ($projeto->anexos) {
            foreach ($projeto->anexos as $anexo) {
                Storage::disk('public')->delete($anexo);
            }
        }

        $projeto->delete();

        return redirect()->route('projetos.index')
                        ->with('success', 'Projeto excluído com sucesso!');
    }

    public function relatorio()
    {
        // Estatísticas gerais
        $estatisticas = [
            'total' => Projeto::count(),
            'por_tipo' => [
                'obra' => Projeto::porTipo('obra')->count(),
                'impedimento' => Projeto::porTipo('impedimento')->count(),
                'reclamacao' => Projeto::porTipo('reclamacao')->count(),
                'solicitacao' => Projeto::porTipo('solicitacao')->count(),
                'entrega' => Projeto::porTipo('entrega')->count(),
            ],
            'por_status' => [
                'pendente' => Projeto::porStatus('pendente')->count(),
                'em_analise' => Projeto::porStatus('em_analise')->count(),
                'aprovado' => Projeto::porStatus('aprovado')->count(),
                'em_andamento' => Projeto::porStatus('em_andamento')->count(),
                'resolvido' => Projeto::porStatus('resolvido')->count(),
                'cancelado' => Projeto::porStatus('cancelado')->count(),
            ],
            'urgentes' => Projeto::urgentes()->count(),
            'em_andamento' => Projeto::emAndamento()->count(),
            'concluidos' => Projeto::concluidos()->count(),
        ];

        // Projetos por bairro
        $projetosPorBairro = Projeto::selectRaw('bairro, COUNT(*) as total')
                                   ->whereNotNull('bairro')
                                   ->groupBy('bairro')
                                   ->orderBy('total', 'desc')
                                   ->get();

        // Projetos recentes
        $projetosRecentes = Projeto::with(['apoiador', 'user'])
                                  ->latest()
                                  ->limit(10)
                                  ->get();

        // Projetos urgentes
        $projetosUrgentes = Projeto::urgentes()
                                  ->with(['apoiador', 'user'])
                                  ->get();

        return view('projetos.relatorio', compact(
            'estatisticas', 
            'projetosPorBairro', 
            'projetosRecentes', 
            'projetosUrgentes'
        ));
    }

    public function updateStatus(Request $request, Projeto $projeto)
    {
        $request->validate([
            'status' => 'required|in:pendente,em_analise,aprovado,recusado,em_andamento,resolvido,cancelado',
            'percentual_conclusao' => 'nullable|integer|min:0|max:100',
        ]);

        $projeto->update([
            'status' => $request->status,
            'percentual_conclusao' => $request->percentual_conclusao ?? $projeto->percentual_conclusao,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status atualizado com sucesso!',
            'projeto' => $projeto->fresh()
        ]);
    }
} 