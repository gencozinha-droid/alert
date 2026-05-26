@extends('layouts.app')

@section('title', 'Templates de Mensagens - ALERT')
@section('page-title', 'Templates de Mensagens')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{
    _templates: {
        feriado: 'Olá [Nome]! Neste [Feriado], quero celebrar [motivo] junto com você. Que possamos sempre trabalhar juntos pelo progresso da nossa cidade. Feliz feriado! 🇧🇷',
        clima: 'Oi [Nome]! Vi que o clima em [Cidade] está [condição]. [Dica relacionada ao clima]. Estou sempre aqui para ajudar! ☔',
        curiosidade: 'Olá [Nome]! Sabia que [Cidade] tem uma história incrível? [Curiosidade específica]. É por essas e outras que amo nossa cidade! 💙',
        personalizada: 'Oi [Nome]! [Mensagem personalizada baseada no contexto fornecido]. Conte sempre comigo! 🤝'
    },
    copiarTemplate(tipo) {
        navigator.clipboard.writeText(this._templates[tipo]).then(() => {
            Alpine.store('toast').show('Template copiado para a área de transferência!', 'success');
        });
    },
    usarTemplate(tipo) {
        location.href = @js(route('comunicacao.index')) + '?template=' + tipo;
    }
}">
    <x-card>
        <x-slot:header>
            <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                <i class="fas fa-file-alt text-alert-primary"></i>
                Templates de Mensagens
            </h3>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('comunicacao.index') }}" variant="primary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach($templates as $key => $template)
                <x-card class="h-full">
                    <x-slot:header>
                        <h4 class="text-sm font-semibold text-gray-800">
                            @switch($key)
                                @case('feriado') 🎉 {{ $template['titulo'] }} @break
                                @case('clima') 🌤️ {{ $template['titulo'] }} @break
                                @case('curiosidade') 💡 {{ $template['titulo'] }} @break
                                @case('personalizada') ✍️ {{ $template['titulo'] }} @break
                                @default {{ $template['titulo'] }}
                            @endswitch
                        </h4>
                    </x-slot:header>

                    <p class="mb-3 text-sm text-gray-600">{{ $template['descricao'] }}</p>

                    <div class="mb-4">
                        <strong class="text-sm text-gray-700">Exemplo de uso:</strong>
                        <div class="mt-2 rounded-lg bg-gray-50 p-3 text-sm text-gray-600">
                            @switch($key)
                                @case('feriado')
                                    <p class="mb-1"><strong>Contexto:</strong> Feriado de 7 de Setembro</p>
                                    <p class="mb-0"><strong>Resultado:</strong> "Olá [Nome]! Neste 7 de Setembro, dia da Independência do Brasil..."</p>
                                    @break
                                @case('clima')
                                    <p class="mb-1"><strong>Contexto:</strong> Previsão de chuva</p>
                                    <p class="mb-0"><strong>Resultado:</strong> "Oi [Nome]! Vi que vai chover hoje em [Cidade]..."</p>
                                    @break
                                @case('curiosidade')
                                    <p class="mb-1"><strong>Contexto:</strong> História local</p>
                                    <p class="mb-0"><strong>Resultado:</strong> "Olá [Nome]! Sabia que [Cidade] tem uma história incrível?..."</p>
                                    @break
                                @case('personalizada')
                                    <p class="mb-1"><strong>Contexto:</strong> Evento específico</p>
                                    <p class="mb-0"><strong>Resultado:</strong> "Oi [Nome]! [Mensagem personalizada]..."</p>
                                    @break
                            @endswitch
                        </div>
                    </div>

                    <div class="flex justify-between gap-2">
                        <x-button type="button" variant="outline-primary" size="sm" @click="copiarTemplate('{{ $key }}')">
                            <i class="fas fa-copy"></i> Copiar Template
                        </x-button>
                        <x-button type="button" variant="primary" size="sm" class="bg-green-600 hover:bg-green-700 focus:ring-green-600" @click="usarTemplate('{{ $key }}')">
                            <i class="fas fa-magic"></i> Usar Template
                        </x-button>
                    </div>
                </x-card>
            @endforeach
        </div>

        <x-card title="Dicas para Mensagens Efetivas" icon="lightbulb" class="mt-6">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <h6 class="mb-3 text-sm font-semibold text-green-700">✅ O que fazer:</h6>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Use o nome da pessoa</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Mencione a cidade/local</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Seja pessoal e caloroso</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Use emojis moderadamente</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Mantenha mensagens curtas</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-600"></i> Ofereça ajuda quando apropriado</li>
                    </ul>
                </div>
                <div>
                    <h6 class="mb-3 text-sm font-semibold text-red-700">❌ O que evitar:</h6>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2"><i class="fas fa-times text-red-600"></i> Mensagens muito longas</li>
                        <li class="flex items-center gap-2"><i class="fas fa-times text-red-600"></i> Excesso de emojis</li>
                        <li class="flex items-center gap-2"><i class="fas fa-times text-red-600"></i> Linguagem muito formal</li>
                        <li class="flex items-center gap-2"><i class="fas fa-times text-red-600"></i> Promessas que não pode cumprir</li>
                        <li class="flex items-center gap-2"><i class="fas fa-times text-red-600"></i> Assuntos políticos polêmicos</li>
                        <li class="flex items-center gap-2"><i class="fas fa-times text-red-600"></i> Enviar em horários inadequados</li>
                    </ul>
                </div>
            </div>
        </x-card>

        <x-card title="Melhores Horários para Envio" icon="clock" class="mt-6">
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach([
                    ['sun', 'Manhã', '8h - 11h', '✅ Período ideal', 'text-amber-500', 'text-green-600'],
                    ['cloud-sun', 'Tarde', '14h - 17h', '✅ Período bom', 'text-cyan-500', 'text-green-600'],
                    ['moon', 'Noite', '19h - 21h', '⚠️ Cuidado', 'text-gray-500', 'text-amber-600'],
                    ['bed', 'Madrugada', '22h - 7h', '❌ Evitar', 'text-red-500', 'text-red-600'],
                ] as [$icon, $titulo, $horario, $status, $iconColor, $statusColor])
                    <div class="text-center">
                        <i class="fas fa-{{ $icon }} mb-2 text-3xl {{ $iconColor }}"></i>
                        <h6 class="font-semibold text-gray-800">{{ $titulo }}</h6>
                        <p class="text-sm text-gray-500">{{ $horario }}</p>
                        <small class="{{ $statusColor }}">{{ $status }}</small>
                    </div>
                @endforeach
            </div>
        </x-card>
    </x-card>
</div>
@endsection
