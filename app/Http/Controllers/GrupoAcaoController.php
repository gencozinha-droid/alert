<?php

namespace App\Http\Controllers;

use App\Models\GrupoAcao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GrupoAcaoController extends Controller
{
    public function index(Request $request)
    {
        $categoria = $request->get('categoria');
        $subcategoria = $request->get('subcategoria');
        $status = $request->get('status');
        
        $query = GrupoAcao::query();
        
        if ($categoria) {
            $query->porCategoria($categoria);
        }
        
        if ($subcategoria) {
            $query->porSubcategoria($subcategoria);
        }
        
        if ($status) {
            $query->porStatus($status);
        }
        
        $grupoAcoes = $query->latest()->paginate(20);
        
        $categorias = [
            GrupoAcao::CATEGORIA_SAUDE => 'Saúde',
            GrupoAcao::CATEGORIA_EDUCACAO => 'Educação',
            GrupoAcao::CATEGORIA_SOMAR => 'SOMAR',
            GrupoAcao::CATEGORIA_SANEMAR => 'SANEMAR',
            GrupoAcao::CATEGORIA_BEM_ESTAR_ANIMAL => 'Bem-Estar Animal',
            GrupoAcao::CATEGORIA_ASSISTENCIA_SOCIAL => 'Assistência Social',
            GrupoAcao::CATEGORIA_EMPREGO => 'Emprego'
        ];
        
        return view('grupo-acoes.index', compact('grupoAcoes', 'categorias', 'categoria', 'subcategoria', 'status'));
    }

    public function create(Request $request)
    {
        $categoria = $request->get('categoria');
        
        $categorias = [
            GrupoAcao::CATEGORIA_SAUDE => 'Saúde',
            GrupoAcao::CATEGORIA_EDUCACAO => 'Educação',
            GrupoAcao::CATEGORIA_SOMAR => 'SOMAR',
            GrupoAcao::CATEGORIA_SANEMAR => 'SANEMAR',
            GrupoAcao::CATEGORIA_BEM_ESTAR_ANIMAL => 'Bem-Estar Animal',
            GrupoAcao::CATEGORIA_ASSISTENCIA_SOCIAL => 'Assistência Social',
            GrupoAcao::CATEGORIA_EMPREGO => 'Emprego'
        ];
        
        $subcategorias = [];
        if ($categoria === GrupoAcao::CATEGORIA_SAUDE) {
            $subcategorias = [
                GrupoAcao::SUBCATEGORIA_BRENDA => 'Brenda',
                GrupoAcao::SUBCATEGORIA_ROBERTA => 'Roberta',
                GrupoAcao::SUBCATEGORIA_ERIKA => 'Érika',
                GrupoAcao::SUBCATEGORIA_ROSANGELA => 'Rosângela'
            ];
        } elseif ($categoria === GrupoAcao::CATEGORIA_EMPREGO) {
            $subcategorias = [
                GrupoAcao::SUBCATEGORIA_PMM => 'PMM',
                GrupoAcao::SUBCATEGORIA_ID => 'ID'
            ];
        }
        
        return view('grupo-acoes.create', compact('categorias', 'subcategorias', 'categoria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'required|in:saude,educacao,somar,sanemar,bem_estar_animal,assistencia_social,emprego',
            'subcategoria' => 'nullable|string',
            'descricao' => 'required|string',
            'status' => 'required|in:pendente,em_andamento,concluido,cancelado',
            'telefone' => 'nullable|string|max:20',
            'data_solicitacao' => 'nullable|date',
            'tipo_solicitacao' => 'nullable|in:consulta,exame',
            'nome_exame' => 'nullable|string|max:255',
            'data_encaminhamento' => 'nullable|date',
            'data_finalizacao' => 'nullable|date',
            'tipo_bem_estar' => 'nullable|in:racao,adocao,castracao,denuncia',
            'tipo_assistencia' => 'nullable|in:cesta_basica,aluguel_social,mumbuca,abrigo',
            'endereco' => 'nullable|string',
            'situacao_atual' => 'nullable|string',
            'tipo_emprego' => 'nullable|in:pedido_emprego,ja_empregado',
            'funcao_desejada' => 'nullable|string|max:255',
            'empresa_contratante' => 'nullable|string|max:255',
            'local_trabalho' => 'nullable|string|max:255',
            'funcao' => 'nullable|string|max:255',
            'setor' => 'nullable|string|max:255',
            'data_admissao' => 'nullable|date',
            'salario' => 'nullable|numeric|min:0',
            'regime_contratacao' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'indicado_por' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string',
            'arquivos.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();
        
        // Processar upload de arquivos
        if ($request->hasFile('arquivos')) {
            $arquivos = [];
            foreach ($request->file('arquivos') as $arquivo) {
                $path = $arquivo->store('grupo-acoes', 'public');
                $arquivos[] = [
                    'nome' => $arquivo->getClientOriginalName(),
                    'path' => $path,
                    'tipo' => $arquivo->getMimeType()
                ];
            }
            $data['arquivos'] = $arquivos;
        }

        GrupoAcao::create($data);

        return redirect()->route('grupo-acoes.index')
            ->with('success', 'Ação criada com sucesso!');
    }

    public function show(GrupoAcao $grupoAcao)
    {
        return view('grupo-acoes.show', compact('grupoAcao'));
    }

    public function edit(GrupoAcao $grupoAcao)
    {
        $categorias = [
            GrupoAcao::CATEGORIA_SAUDE => 'Saúde',
            GrupoAcao::CATEGORIA_EDUCACAO => 'Educação',
            GrupoAcao::CATEGORIA_SOMAR => 'SOMAR',
            GrupoAcao::CATEGORIA_SANEMAR => 'SANEMAR',
            GrupoAcao::CATEGORIA_BEM_ESTAR_ANIMAL => 'Bem-Estar Animal',
            GrupoAcao::CATEGORIA_ASSISTENCIA_SOCIAL => 'Assistência Social',
            GrupoAcao::CATEGORIA_EMPREGO => 'Emprego'
        ];
        
        $subcategorias = [];
        if ($grupoAcao->categoria === GrupoAcao::CATEGORIA_SAUDE) {
            $subcategorias = [
                GrupoAcao::SUBCATEGORIA_BRENDA => 'Brenda',
                GrupoAcao::SUBCATEGORIA_ROBERTA => 'Roberta',
                GrupoAcao::SUBCATEGORIA_ERIKA => 'Érika',
                GrupoAcao::SUBCATEGORIA_ROSANGELA => 'Rosângela'
            ];
        } elseif ($grupoAcao->categoria === GrupoAcao::CATEGORIA_EMPREGO) {
            $subcategorias = [
                GrupoAcao::SUBCATEGORIA_PMM => 'PMM',
                GrupoAcao::SUBCATEGORIA_ID => 'ID'
            ];
        }
        
        return view('grupo-acoes.edit', compact('grupoAcao', 'categorias', 'subcategorias'));
    }

    public function update(Request $request, GrupoAcao $grupoAcao)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'required|in:saude,educacao,somar,sanemar,bem_estar_animal,assistencia_social,emprego',
            'subcategoria' => 'nullable|string',
            'descricao' => 'required|string',
            'status' => 'required|in:pendente,em_andamento,concluido,cancelado',
            'telefone' => 'nullable|string|max:20',
            'data_solicitacao' => 'nullable|date',
            'tipo_solicitacao' => 'nullable|in:consulta,exame',
            'nome_exame' => 'nullable|string|max:255',
            'data_encaminhamento' => 'nullable|date',
            'data_finalizacao' => 'nullable|date',
            'tipo_bem_estar' => 'nullable|in:racao,adocao,castracao,denuncia',
            'tipo_assistencia' => 'nullable|in:cesta_basica,aluguel_social,mumbuca,abrigo',
            'endereco' => 'nullable|string',
            'situacao_atual' => 'nullable|string',
            'tipo_emprego' => 'nullable|in:pedido_emprego,ja_empregado',
            'funcao_desejada' => 'nullable|string|max:255',
            'empresa_contratante' => 'nullable|string|max:255',
            'local_trabalho' => 'nullable|string|max:255',
            'funcao' => 'nullable|string|max:255',
            'setor' => 'nullable|string|max:255',
            'data_admissao' => 'nullable|date',
            'salario' => 'nullable|numeric|min:0',
            'regime_contratacao' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'indicado_por' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string',
            'arquivos.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();
        
        // Processar upload de arquivos
        if ($request->hasFile('arquivos')) {
            $arquivos = $grupoAcao->arquivos ?? [];
            foreach ($request->file('arquivos') as $arquivo) {
                $path = $arquivo->store('grupo-acoes', 'public');
                $arquivos[] = [
                    'nome' => $arquivo->getClientOriginalName(),
                    'path' => $path,
                    'tipo' => $arquivo->getMimeType()
                ];
            }
            $data['arquivos'] = $arquivos;
        }

        $grupoAcao->update($data);

        return redirect()->route('grupo-acoes.index')
            ->with('success', 'Ação atualizada com sucesso!');
    }

    public function destroy(GrupoAcao $grupoAcao)
    {
        // Remover arquivos
        if ($grupoAcao->arquivos) {
            foreach ($grupoAcao->arquivos as $arquivo) {
                Storage::disk('public')->delete($arquivo['path']);
            }
        }
        
        $grupoAcao->delete();

        return redirect()->route('grupo-acoes.index')
            ->with('success', 'Ação removida com sucesso!');
    }

    public function relatorio(Request $request)
    {
        $categoria = $request->get('categoria');
        $dataInicio = $request->get('data_inicio', now()->startOfMonth()->format('Y-m-d'));
        $dataFim = $request->get('data_fim', now()->endOfMonth()->format('Y-m-d'));
        
        $query = GrupoAcao::query();
        
        if ($categoria) {
            $query->porCategoria($categoria);
        }
        
        $grupoAcoes = $query->whereBetween('data_solicitacao', [$dataInicio, $dataFim])
            ->latest()
            ->get();
            
        $estatisticas = [
            'total' => $grupoAcoes->count(),
            'pendentes' => $grupoAcoes->where('status', 'pendente')->count(),
            'em_andamento' => $grupoAcoes->where('status', 'em_andamento')->count(),
            'concluidos' => $grupoAcoes->where('status', 'concluido')->count(),
            'cancelados' => $grupoAcoes->where('status', 'cancelado')->count()
        ];
        
        $categorias = [
            GrupoAcao::CATEGORIA_SAUDE => 'Saúde',
            GrupoAcao::CATEGORIA_EDUCACAO => 'Educação',
            GrupoAcao::CATEGORIA_SOMAR => 'SOMAR',
            GrupoAcao::CATEGORIA_SANEMAR => 'SANEMAR',
            GrupoAcao::CATEGORIA_BEM_ESTAR_ANIMAL => 'Bem-Estar Animal',
            GrupoAcao::CATEGORIA_ASSISTENCIA_SOCIAL => 'Assistência Social',
            GrupoAcao::CATEGORIA_EMPREGO => 'Emprego'
        ];
        
        return view('grupo-acoes.relatorio', compact('grupoAcoes', 'estatisticas', 'categorias', 'categoria', 'dataInicio', 'dataFim'));
    }
} 