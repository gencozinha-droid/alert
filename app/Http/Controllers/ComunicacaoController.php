<?php

namespace App\Http\Controllers;

use App\Models\Apoiador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ComunicacaoController extends Controller
{
    public function index()
    {
        $apoiadores = Apoiador::where('ativo', true)->get();
        
        return view('comunicacao.index', compact('apoiadores'));
    }

    public function gerarMensagem(Request $request)
    {
        $request->validate([
            'tipo_mensagem' => 'required|in:feriado,clima,curiosidade,personalizada',
            'apoiador_id' => 'required|exists:apoiadores,id',
            'contexto' => 'nullable|string',
            'tom_voz' => 'nullable|in:formal,amigavel,profissional,descontraido',
            'objetivo' => 'nullable|in:informar,persuadir,agradecer,convite'
        ]);

        $apoiador = Apoiador::findOrFail($request->apoiador_id);
        
        $mensagem = $this->gerarMensagemComIA($apoiador, $request->tipo_mensagem, $request->contexto, $request->tom_voz, $request->objetivo);

        return response()->json([
            'success' => true,
            'mensagem' => $mensagem
        ]);
    }

    public function enviarMensagem(Request $request)
    {
        $request->validate([
            'apoiador_id' => 'required|exists:apoiadores,id',
            'mensagem' => 'required|string',
            'canal' => 'required|in:whatsapp,email,sms'
        ]);

        $apoiador = Apoiador::findOrFail($request->apoiador_id);
        
        // Aqui seria implementada a integração real com APIs
        $resultado = $this->enviarMensagemReal($apoiador, $request->mensagem, $request->canal);

        return response()->json([
            'success' => $resultado,
            'message' => $resultado ? 'Mensagem enviada com sucesso!' : 'Erro ao enviar mensagem.'
        ]);
    }

    public function templateMensagens()
    {
        $templates = [
            'feriado' => [
                'titulo' => 'Mensagem de Feriado',
                'descricao' => 'Gera mensagem personalizada para feriados nacionais'
            ],
            'clima' => [
                'titulo' => 'Mensagem do Clima',
                'descricao' => 'Gera mensagem baseada no clima local'
            ],
            'curiosidade' => [
                'titulo' => 'Curiosidade Local',
                'descricao' => 'Gera mensagem com curiosidades da cidade'
            ],
            'personalizada' => [
                'titulo' => 'Mensagem Personalizada',
                'descricao' => 'Gera mensagem baseada em contexto específico'
            ]
        ];

        return view('comunicacao.templates', compact('templates'));
    }

    private function gerarMensagemComIA($apoiador, $tipo, $contexto = null, $tomVoz = null, $objetivo = null)
    {
        $prompt = $this->construirPrompt($apoiador, $tipo, $contexto, $tomVoz, $objetivo);
        
        try {
            // Simulação de chamada para API de IA
            // Em produção, seria uma chamada real para OpenAI, Google AI, etc.
            $response = $this->simularChamadaIA($prompt);
            
            return $response;
        } catch (\Exception $e) {
            Log::error('Erro ao gerar mensagem com IA: ' . $e->getMessage());
            return $this->gerarMensagemFallback($apoiador, $tipo);
        }
    }

    private function construirPrompt($apoiador, $tipo, $contexto, $tomVoz = null, $objetivo = null)
    {
        $base = "Gere uma mensagem personalizada para {$apoiador->nome} ";
        
        // Adicionar tom de voz
        if ($tomVoz) {
            $base .= "com tom {$tomVoz} ";
        }
        
        // Adicionar objetivo
        if ($objetivo) {
            $base .= "com objetivo de {$objetivo} ";
        }
        
        switch ($tipo) {
            case 'feriado':
                return $base . "sobre o feriado de hoje. Seja cordial e mencione a importância da data.";
            case 'clima':
                return $base . "sobre o clima de hoje. Seja atencioso e ofereça dicas se necessário.";
            case 'curiosidade':
                return $base . "com uma curiosidade interessante sobre nossa cidade. Seja envolvente.";
            case 'personalizada':
                return $base . "com o seguinte contexto: {$contexto}. Seja natural e personalizado.";
            default:
                return $base . "com uma mensagem geral de boas-vindas.";
        }
    }

    private function simularChamadaIA($prompt)
    {
        // Simulação de resposta da IA
        $respostas = [
            "Olá! Espero que esteja tendo um ótimo dia. Gostaria de compartilhar uma mensagem especial com você.",
            "Oi! Que tal conversarmos sobre algo interessante que aconteceu hoje?",
            "Olá! Tenho uma novidade legal para compartilhar com você.",
            "Oi! Como vai? Temos algo interessante para conversar."
        ];
        
        return $respostas[array_rand($respostas)] . " " . $prompt;
    }

    private function gerarMensagemFallback($apoiador, $tipo)
    {
        $mensagens = [
            'feriado' => "Olá {$apoiador->nome}! Desejo um ótimo feriado para você e sua família.",
            'clima' => "Oi {$apoiador->nome}! Como está o clima por aí? Espero que esteja agradável.",
            'curiosidade' => "Olá {$apoiador->nome}! Sabia que nossa cidade tem uma história incrível?",
            'personalizada' => "Oi {$apoiador->nome}! Como vai? Gostaria de conversar sobre algo importante."
        ];

        return $mensagens[$tipo] ?? "Olá {$apoiador->nome}! Como vai?";
    }

    private function enviarMensagemReal($apoiador, $mensagem, $canal)
    {
        // Simulação de envio de mensagem
        // Em produção, seria integração real com WhatsApp Business API, etc.
        
        Log::info("Mensagem enviada para {$apoiador->nome} via {$canal}: {$mensagem}");
        
        return true; // Simulação de sucesso
    }
} 