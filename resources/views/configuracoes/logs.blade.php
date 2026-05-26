@extends('layouts.app')

@section('title', 'Logs do Sistema')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-page-header
        title="Logs do Sistema"
        subtitle="Visualize, baixe e gerencie arquivos de log"
        icon="file-alt"
    >
        <x-slot:actions>
            <x-button href="{{ route('configuracoes.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-list text-alert-primary mr-2"></i>Arquivos de Log
                    </h3>
                </x-slot:header>

                @if(count($logs) > 0)
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th class="px-3 py-2 font-semibold text-gray-700">Arquivo</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Tamanho</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Modificação</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                            </tr>
                        </x-slot:head>
                        @foreach($logs as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">
                                    <i class="fas fa-file-alt text-alert-primary mr-2"></i>
                                    <strong class="text-gray-900">{{ $log['name'] }}</strong>
                                </td>
                                <td class="px-3 py-2 text-gray-600">
                                    @if($log['size'] < 1024)
                                        {{ $log['size'] }} B
                                    @elseif($log['size'] < 1048576)
                                        {{ round($log['size'] / 1024, 2) }} KB
                                    @else
                                        {{ round($log['size'] / 1048576, 2) }} MB
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-gray-600">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ date('d/m/Y H:i:s', $log['modified']) }}
                                </td>
                                <td class="px-3 py-2">
                                    <div class="flex items-center gap-1">
                                        <x-button href="{{ route('configuracoes.download-log', $log['name']) }}" variant="success" size="sm" title="Download">
                                            <i class="fas fa-download"></i>
                                        </x-button>
                                        <x-button variant="info" size="sm" title="Visualizar" disabled>
                                            <i class="fas fa-eye"></i>
                                        </x-button>
                                        <x-button variant="danger" size="sm" title="Excluir" disabled>
                                            <i class="fas fa-trash"></i>
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <x-alert variant="info">
                        <i class="fas fa-info-circle"></i>
                        Nenhum arquivo de log encontrado.
                    </x-alert>
                @endif
            </x-card>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">Resumo</h3>
                </x-slot:header>
                <div class="flex items-center gap-3 rounded-lg bg-gray-50 p-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-cyan-100">
                        <i class="fas fa-file-alt text-cyan-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total de Logs</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($logs) }}</p>
                    </div>
                </div>
                <ul class="mt-4 space-y-2 text-sm text-gray-600">
                    <li><x-badge variant="danger" class="mr-2">●</x-badge> Laravel.log — logs gerais</li>
                    <li><x-badge variant="warning" class="mr-2">●</x-badge> Error.log — erros</li>
                    <li><x-badge variant="info" class="mr-2">●</x-badge> Access.log — acesso</li>
                    <li><x-badge variant="success" class="mr-2">●</x-badge> Security.log — segurança</li>
                </ul>
            </x-card>

            <x-card x-data="{ level: 'info', retention: 30 }">
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-tools text-alert-primary mr-2"></i>Ferramentas
                    </h3>
                </x-slot:header>
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label for="log_level" class="block text-sm font-medium text-gray-700">Nível de Log</label>
                        <select id="log_level" x-model="level" disabled
                            class="w-full rounded border border-gray-300 p-2 text-sm bg-gray-50">
                            <option value="debug">Debug</option>
                            <option value="info">Info</option>
                            <option value="warning">Warning</option>
                            <option value="error">Error</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label for="log_retention" class="block text-sm font-medium text-gray-700">Retenção (dias)</label>
                        <input type="number" id="log_retention" x-model="retention" min="1" max="365" disabled
                            class="w-full rounded border border-gray-300 p-2 text-sm bg-gray-50">
                    </div>
                    <x-button variant="warning" class="w-full" disabled>
                        <i class="fas fa-broom"></i> Limpar Logs Antigos
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>

    <x-alert variant="warning" class="mt-4">
        <h5 class="mb-2 font-semibold"><i class="fas fa-exclamation-triangle"></i> Importante</h5>
        <ul class="list-inside list-disc space-y-1 text-sm">
            <li>Os logs podem conter informações sensíveis. Mantenha-os seguros.</li>
            <li>Faça backup dos logs antes de limpar.</li>
            <li>Em produção, configure rotação automática de logs.</li>
            <li>Monitore regularmente o tamanho dos arquivos.</li>
        </ul>
    </x-alert>
</div>
@endsection
