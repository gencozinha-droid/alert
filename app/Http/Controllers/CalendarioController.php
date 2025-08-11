<?php

namespace App\Http\Controllers;

use App\Models\Encontro;
use App\Models\Tarefa;
use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    public function index()
    {
        $encontros = Encontro::with(['entidade', 'user'])
            ->where('data_encontro', '>=', now()->subDays(30))
            ->where('data_encontro', '<=', now()->addDays(90))
            ->get();

        $tarefas = \App\Models\Tarefa::with('user')
            ->where('data_limite', '>=', now()->subDays(30))
            ->where('data_limite', '<=', now()->addDays(90))
            ->get();

        return view('calendario.index', compact('encontros', 'tarefas'));
    }

    public function eventos()
    {
        $encontros = Encontro::with(['entidade', 'user'])
            ->where('data_encontro', '>=', request('start', now()->subDays(30)))
            ->where('data_encontro', '<=', request('end', now()->addDays(90)))
            ->get()
            ->map(function ($encontro) {
                return [
                    'id' => 'encontro_' . $encontro->id,
                    'title' => $encontro->titulo,
                    'start' => $encontro->data_encontro->format('Y-m-d') . ($encontro->hora_inicio ? 'T' . $encontro->hora_inicio->format('H:i:s') : ''),
                    'end' => $encontro->data_encontro->format('Y-m-d') . ($encontro->hora_fim ? 'T' . $encontro->hora_fim->format('H:i:s') : ''),
                    'backgroundColor' => $this->getEventColor($encontro->tipo_encontro),
                    'borderColor' => $this->getEventColor($encontro->tipo_encontro),
                    'extendedProps' => [
                        'tipo' => 'encontro',
                        'entidade' => $encontro->entidade->nome,
                        'status' => $encontro->status
                    ]
                ];
            });

        $tarefas = \App\Models\Tarefa::with('user')
            ->where('data_limite', '>=', request('start', now()->subDays(30)))
            ->where('data_limite', '<=', request('end', now()->addDays(90)))
            ->get()
            ->map(function ($tarefa) {
                return [
                    'id' => 'tarefa_' . $tarefa->id,
                    'title' => $tarefa->titulo,
                    'start' => $tarefa->data_limite->format('Y-m-d'),
                    'backgroundColor' => $this->getTaskColor($tarefa->prioridade),
                    'borderColor' => $this->getTaskColor($tarefa->prioridade),
                    'extendedProps' => [
                        'tipo' => 'tarefa',
                        'prioridade' => $tarefa->prioridade,
                        'status' => $tarefa->status
                    ]
                ];
            });

        return response()->json($encontros->merge($tarefas));
    }

    private function getEventColor($tipo)
    {
        return match($tipo) {
            'reuniao' => '#007bff',
            'evento' => '#28a745',
            'visita' => '#ffc107',
            'parceria' => '#17a2b8',
            'apresentacao' => '#6f42c1',
            default => '#6c757d'
        };
    }

    private function getTaskColor($prioridade)
    {
        return match($prioridade) {
            'urgente' => '#dc3545',
            'alta' => '#fd7e14',
            'media' => '#ffc107',
            'baixa' => '#28a745',
            default => '#6c757d'
        };
    }
}
