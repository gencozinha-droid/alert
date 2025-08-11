@extends('layouts.app')

@section('title', 'Templates de Mensagens - ALERT')
@section('page-title', 'Templates de Mensagens')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Templates de Mensagens
                </h5>
                <a href="{{ route('comunicacao.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($templates as $key => $template)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    @switch($key)
                                        @case('feriado')
                                            🎉 {{ $template['titulo'] }}
                                            @break
                                        @case('clima')
                                            🌤️ {{ $template['titulo'] }}
                                            @break
                                        @case('curiosidade')
                                            💡 {{ $template['titulo'] }}
                                            @break
                                        @case('personalizada')
                                            ✍️ {{ $template['titulo'] }}
                                            @break
                                        @default
                                            {{ $template['titulo'] }}
                                    @endswitch
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">{{ $template['descricao'] }}</p>
                                
                                <div class="mb-3">
                                    <strong>Exemplo de uso:</strong>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        @switch($key)
                                            @case('feriado')
                                                <p class="mb-1"><strong>Contexto:</strong> Feriado de 7 de Setembro</p>
                                                <p class="mb-0"><strong>Resultado:</strong> "Olá [Nome]! Neste 7 de Setembro, dia da Independência do Brasil, quero celebrar nossa liberdade e união. Que possamos sempre trabalhar juntos pelo progresso da nossa cidade. Feliz feriado! 🇧🇷"</p>
                                                @break
                                            @case('clima')
                                                <p class="mb-1"><strong>Contexto:</strong> Previsão de chuva</p>
                                                <p class="mb-0"><strong>Resultado:</strong> "Oi [Nome]! Vi que vai chover hoje em [Cidade]. Lembre-se de levar o guarda-chuva e tomar cuidado nas ruas. Estou sempre aqui para ajudar! ☔"</p>
                                                @break
                                            @case('curiosidade')
                                                <p class="mb-1"><strong>Contexto:</strong> História local</p>
                                                <p class="mb-0"><strong>Resultado:</strong> "Olá [Nome]! Sabia que [Cidade] tem uma história incrível? [Curiosidade específica]. É por essas e outras que amo nossa cidade! 💙"</p>
                                                @break
                                            @case('personalizada')
                                                <p class="mb-1"><strong>Contexto:</strong> Evento específico</p>
                                                <p class="mb-0"><strong>Resultado:</strong> "Oi [Nome]! [Mensagem personalizada baseada no contexto fornecido]. Conte sempre comigo! 🤝"</p>
                                                @break
                                        @endswitch
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-primary btn-sm" 
                                            onclick="copiarTemplate('{{ $key }}')">
                                        <i class="fas fa-copy me-1"></i>Copiar Template
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" 
                                            onclick="usarTemplate('{{ $key }}')">
                                        <i class="fas fa-magic me-1"></i>Usar Template
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-lightbulb me-2"></i>
                                    Dicas para Mensagens Efetivas
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-primary">✅ O que fazer:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i>Use o nome da pessoa</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Mencione a cidade/local</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Seja pessoal e caloroso</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Use emojis moderadamente</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Mantenha mensagens curtas</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Ofereça ajuda quando apropriado</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-danger">❌ O que evitar:</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-times text-danger me-2"></i>Mensagens muito longas</li>
                                            <li><i class="fas fa-times text-danger me-2"></i>Excesso de emojis</li>
                                            <li><i class="fas fa-times text-danger me-2"></i>Linguagem muito formal</li>
                                            <li><i class="fas fa-times text-danger me-2"></i>Promessas que não pode cumprir</li>
                                            <li><i class="fas fa-times text-danger me-2"></i>Assuntos políticos polêmicos</li>
                                            <li><i class="fas fa-times text-danger me-2"></i>Enviar em horários inadequados</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    Melhores Horários para Envio
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <i class="fas fa-sun fa-2x text-warning mb-2"></i>
                                            <h6>Manhã</h6>
                                            <p class="text-muted">8h - 11h</p>
                                            <small class="text-success">✅ Período ideal</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <i class="fas fa-cloud-sun fa-2x text-info mb-2"></i>
                                            <h6>Tarde</h6>
                                            <p class="text-muted">14h - 17h</p>
                                            <small class="text-success">✅ Período bom</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <i class="fas fa-moon fa-2x text-secondary mb-2"></i>
                                            <h6>Noite</h6>
                                            <p class="text-muted">19h - 21h</p>
                                            <small class="text-warning">⚠️ Cuidado</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <i class="fas fa-bed fa-2x text-danger mb-2"></i>
                                            <h6>Madrugada</h6>
                                            <p class="text-muted">22h - 7h</p>
                                            <small class="text-danger">❌ Evitar</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copiarTemplate(tipo) {
    const templates = {
        'feriado': 'Olá [Nome]! Neste [Feriado], quero celebrar [motivo] junto com você. Que possamos sempre trabalhar juntos pelo progresso da nossa cidade. Feliz feriado! 🇧🇷',
        'clima': 'Oi [Nome]! Vi que o clima em [Cidade] está [condição]. [Dica relacionada ao clima]. Estou sempre aqui para ajudar! ☔',
        'curiosidade': 'Olá [Nome]! Sabia que [Cidade] tem uma história incrível? [Curiosidade específica]. É por essas e outras que amo nossa cidade! 💙',
        'personalizada': 'Oi [Nome]! [Mensagem personalizada baseada no contexto fornecido]. Conte sempre comigo! 🤝'
    };
    
    navigator.clipboard.writeText(templates[tipo]).then(() => {
        alert('Template copiado para a área de transferência!');
    });
}

function usarTemplate(tipo) {
    // Redirecionar para a página de comunicação com o template selecionado
    window.location.href = '{{ route("comunicacao.index") }}?template=' + tipo;
}
</script>
@endpush 