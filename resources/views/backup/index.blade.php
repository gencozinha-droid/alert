@extends('layouts.app')

@section('title', 'Gerenciar Backup')

@section('content')
<div class="mx-auto max-w-7xl p-4" x-data="{ restoreFile: '' }">
    <x-page-header
        title="Gerenciar Backup"
        subtitle="Crie, restaure e exporte backups do sistema"
        icon="database"
    >
        <x-slot:actions>
            <x-confirm-form action="{{ route('backup.create') }}" method="POST" message="Tem certeza que deseja criar um novo backup?">
                @csrf
                <x-button type="submit" variant="primary">
                    <i class="fas fa-plus"></i> Criar Backup
                </x-button>
            </x-confirm-form>
        </x-slot:actions>
    </x-page-header>

    @if(session('success'))
        <x-alert variant="success">{{ session('success') }}</x-alert>
    @endif
    @if(session('error'))
        <x-alert variant="danger">{{ session('error') }}</x-alert>
    @endif

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-list text-alert-primary mr-2"></i>Backups Disponíveis
                    </h3>
                </x-slot:header>

                @if(count($backups) > 0)
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th class="px-3 py-2 font-semibold text-gray-700">Arquivo</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Tamanho</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Criação</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                            </tr>
                        </x-slot:head>
                        @foreach($backups as $backup)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">
                                    <i class="fas fa-file-archive text-alert-primary mr-2"></i>
                                    <strong class="text-gray-900">{{ $backup['name'] }}</strong>
                                </td>
                                <td class="px-3 py-2 text-gray-600">
                                    @if($backup['size'] < 1024)
                                        {{ $backup['size'] }} B
                                    @elseif($backup['size'] < 1048576)
                                        {{ round($backup['size'] / 1024, 2) }} KB
                                    @else
                                        {{ round($backup['size'] / 1048576, 2) }} MB
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-gray-600">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ date('d/m/Y H:i:s', $backup['modified']) }}
                                </td>
                                <td class="px-3 py-2">
                                    @if($backup['type'] == 'sql')
                                        <x-badge variant="info">Banco de Dados</x-badge>
                                    @elseif($backup['type'] == 'zip')
                                        <x-badge variant="warning">Uploads</x-badge>
                                    @else
                                        <x-badge variant="secondary">{{ strtoupper($backup['type']) }}</x-badge>
                                    @endif
                                </td>
                                <td class="px-3 py-2">
                                    <div class="flex items-center gap-1">
                                        <x-button href="{{ route('backup.download', $backup['name']) }}" variant="success" size="sm" title="Download">
                                            <i class="fas fa-download"></i>
                                        </x-button>
                                        @if($backup['type'] == 'sql')
                                            <x-button type="button" variant="warning" size="sm" title="Restaurar"
                                                @click="restoreFile = '{{ $backup['name'] }}'; $dispatch('open-modal', { name: 'restore' })">
                                                <i class="fas fa-undo"></i>
                                            </x-button>
                                        @endif
                                        <x-confirm-form action="{{ route('backup.delete', $backup['name']) }}" method="DELETE" message="Tem certeza que deseja excluir este backup?">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="danger" size="sm" title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </x-button>
                                        </x-confirm-form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <x-alert variant="info">
                        <i class="fas fa-info-circle"></i>
                        Nenhum backup encontrado. Clique em "Criar Backup" para gerar o primeiro.
                    </x-alert>
                @endif
            </x-card>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">Resumo</h3>
                </x-slot:header>
                <div class="flex items-center gap-3 rounded-lg bg-gray-50 p-4 mb-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-cyan-100">
                        <i class="fas fa-database text-cyan-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total de Backups</p>
                        <p class="text-2xl font-bold text-gray-900">{{ count($backups) }}</p>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-gray-600 mb-4">
                    <li><x-badge variant="info" class="mr-1">●</x-badge> Banco: arquivos .sql</li>
                    <li><x-badge variant="warning" class="mr-1">●</x-badge> Uploads: arquivos .zip</li>
                </ul>
                <p class="text-sm text-gray-500">Último backup:</p>
                @if(count($backups) > 0)
                    <p class="font-medium text-gray-800">{{ date('d/m/Y H:i:s', $backups[0]['modified']) }}</p>
                @else
                    <p class="text-gray-400">Nenhum realizado</p>
                @endif
            </x-card>

            <x-card>
                <x-slot:header>
                    <h3 class="text-base font-semibold text-gray-800">
                        <i class="fas fa-upload text-alert-primary mr-2"></i>Restaurar Backup
                    </h3>
                </x-slot:header>
                <x-confirm-form action="{{ route('backup.restore') }}" method="POST" message="Tem certeza? Todos os dados atuais serão perdidos!" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-2 mb-4">
                        <label for="backup_file" class="block text-sm font-medium text-gray-700">Arquivo .sql</label>
                        <input type="file" name="backup_file" id="backup_file" accept=".sql" required
                            class="w-full rounded border border-gray-300 p-2 text-sm @error('backup_file') border-red-500 @enderror">
                        @error('backup_file')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <x-alert variant="warning" class="mb-4">
                        <strong>Atenção:</strong> Restaurar substitui todos os dados atuais.
                    </x-alert>
                    <x-button type="submit" variant="warning" class="w-full">
                        <i class="fas fa-undo"></i> Restaurar Backup
                    </x-button>
                </x-confirm-form>
            </x-card>
        </div>
    </div>

    <x-alert variant="info" class="mt-4">
        <h5 class="mb-2 font-semibold"><i class="fas fa-info-circle"></i> Dicas sobre Backup</h5>
        <ul class="list-inside list-disc space-y-1 text-sm">
            <li><strong>Frequência:</strong> Backup diário em produção</li>
            <li><strong>Armazenamento:</strong> Local seguro e separado</li>
            <li><strong>Teste:</strong> Teste restauração regularmente</li>
            <li><strong>Retenção:</strong> Mantenha por pelo menos 30 dias</li>
        </ul>
        <p class="mt-2 text-sm">Inclui banco SQLite e arquivos de upload.</p>
    </x-alert>

    <x-modal name="restore" maxWidth="lg">
        <x-slot:header>
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-exclamation-triangle text-amber-500 mr-2"></i>
                Confirmar Restauração
            </h3>
        </x-slot:header>
        <p class="text-sm text-gray-600 mb-4">
            Restaurar o backup <strong x-text="restoreFile"></strong>?
        </p>
        <x-alert variant="danger" class="mb-4">
            Esta ação substitui todos os dados atuais do sistema!
        </x-alert>
        <div class="flex justify-end gap-2">
            <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'restore')">
                Cancelar
            </x-button>
            <form action="{{ route('backup.restore') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="backup_file" :value="restoreFile">
                <x-button type="submit" variant="warning">
                    <i class="fas fa-undo"></i> Confirmar
                </x-button>
            </form>
        </div>
    </x-modal>
</div>
@endsection
