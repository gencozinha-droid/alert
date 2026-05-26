@extends('layouts.app')

@section('title', 'Detalhes do Compromisso - ALERT')
@section('page-title', 'Detalhes do Compromisso')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card title="Detalhes do Compromisso" icon="calendar-check">
        <x-slot:actions>
            <x-button href="{{ route('agenda.edit', $agenda) }}" variant="warning" size="sm"><i class="fas fa-edit"></i> Editar</x-button>
            <x-button href="{{ route('agenda.index') }}" variant="secondary" size="sm"><i class="fas fa-arrow-left"></i> Voltar</x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Informações Básicas</h6>
                <dl class="space-y-3 text-sm">
                    <div><dt class="font-medium text-gray-700">Nome</dt><dd class="text-gray-900">{{ $agenda->nome }}</dd></div>
                    <div><dt class="font-medium text-gray-700">Data</dt><dd class="text-gray-900">{{ \Carbon\Carbon::parse($agenda->data)->format('d/m/Y') }}</dd></div>
                    <div><dt class="font-medium text-gray-700">Horário</dt><dd class="text-gray-900">{{ \Carbon\Carbon::parse($agenda->horario)->format('H:i') }}</dd></div>
                    <div><dt class="font-medium text-gray-700">Telefone</dt><dd class="text-gray-900">{{ $agenda->telefone ?? 'Não informado' }}</dd></div>
                </dl>
            </div>
            <div>
                <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Status e Observações</h6>
                <div class="mb-3">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Status</span>
                    @switch($agenda->status)
                        @case('agendado') <x-badge variant="warning">Agendado</x-badge> @break
                        @case('confirmado') <x-badge variant="info">Confirmado</x-badge> @break
                        @case('realizado') <x-badge variant="success">Realizado</x-badge> @break
                        @case('cancelado') <x-badge variant="danger">Cancelado</x-badge> @break
                    @endswitch
                </div>
                <div class="mb-3">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Descrição</span>
                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm">{{ $agenda->descricao }}</div>
                </div>
                @if($agenda->observacoes)
                    <div>
                        <span class="mb-1 block text-sm font-medium text-gray-700">Observações</span>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm">{{ $agenda->observacoes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <hr class="my-6 border-gray-200">
        <h6 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">Informações do Sistema</h6>
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
            <div><dt class="font-medium text-gray-700">Criado em</dt><dd>{{ $agenda->created_at->format('d/m/Y H:i') }}</dd></div>
            <div><dt class="font-medium text-gray-700">Última atualização</dt><dd>{{ $agenda->updated_at->format('d/m/Y H:i') }}</dd></div>
            <div><dt class="font-medium text-gray-700">ID</dt><dd>{{ $agenda->id }}</dd></div>
        </dl>
    </x-card>
</div>
@endsection
