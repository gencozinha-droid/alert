@extends('layouts.app')

@section('title', 'Detalhes da Entidade')

@section('content')
<div class="mx-auto max-w-7xl p-4">
    <x-card>
        <x-slot:header>
            <div>
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800">
                    <i class="fas fa-building text-alert-primary"></i>
                    {{ $entidade->nome }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">{{ $entidade->tipo_label }}</p>
            </div>
        </x-slot:header>
        <x-slot:actions>
            <x-button href="{{ route('entidades.edit', $entidade) }}" variant="warning">
                <i class="fas fa-edit"></i> Editar
            </x-button>
            <x-button href="{{ route('entidades.index') }}" variant="secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </x-button>
        </x-slot:actions>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-8">
                <x-card title="Informações Básicas" icon="info-circle">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-sm">
                        <dl class="space-y-2">
                            <div><dt class="font-semibold text-gray-700">Nome</dt><dd class="text-gray-600">{{ $entidade->nome }}</dd></div>
                            <div><dt class="font-semibold text-gray-700">Tipo</dt><dd class="text-gray-600">{{ $entidade->tipo_label }}</dd></div>
                            <div><dt class="font-semibold text-gray-700">CNPJ</dt><dd class="text-gray-600">{{ $entidade->cnpj ?? 'N/A' }}</dd></div>
                            <div class="flex items-center gap-2">
                                <dt class="font-semibold text-gray-700">Status</dt>
                                <dd><x-badge variant="{{ $entidade->status_color }}">{{ ucfirst($entidade->status) }}</x-badge></dd>
                            </div>
                            @if($entidade->area_atuacao)
                            <div><dt class="font-semibold text-gray-700">Área de Atuação</dt><dd class="text-gray-600">{{ $entidade->area_atuacao }}</dd></div>
                            @endif
                        </dl>
                        <dl class="space-y-2">
                            <div><dt class="font-semibold text-gray-700">Endereço</dt><dd class="text-gray-600">{{ $entidade->endereco }}</dd></div>
                            <div><dt class="font-semibold text-gray-700">Bairro</dt><dd class="text-gray-600">{{ $entidade->bairro }}</dd></div>
                            <div><dt class="font-semibold text-gray-700">Cidade</dt><dd class="text-gray-600">{{ $entidade->cidade }}/{{ $entidade->estado }}</dd></div>
                            <div><dt class="font-semibold text-gray-700">CEP</dt><dd class="text-gray-600">{{ $entidade->cep }}</dd></div>
                        </dl>
                    </div>
                </x-card>

                <x-card title="Contato" icon="phone">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 text-sm">
                        <dl class="space-y-2">
                            @if($entidade->telefone)
                            <div><dt class="font-semibold text-gray-700">Telefone</dt><dd class="text-gray-600">{{ $entidade->telefone }}</dd></div>
                            @endif
                            @if($entidade->email)
                            <div>
                                <dt class="font-semibold text-gray-700">E-mail</dt>
                                <dd><a href="mailto:{{ $entidade->email }}" class="text-alert-primary hover:underline">{{ $entidade->email }}</a></dd>
                            </div>
                            @endif
                            @if($entidade->website)
                            <div>
                                <dt class="font-semibold text-gray-700">Website</dt>
                                <dd><a href="{{ $entidade->website }}" target="_blank" class="text-alert-primary hover:underline">{{ $entidade->website }}</a></dd>
                            </div>
                            @endif
                        </dl>
                        <dl class="space-y-2">
                            @if($entidade->responsavel_nome)
                            <div><dt class="font-semibold text-gray-700">Responsável</dt><dd class="text-gray-600">{{ $entidade->responsavel_nome }}</dd></div>
                            @if($entidade->responsavel_cargo)
                            <div><dt class="font-semibold text-gray-700">Cargo</dt><dd class="text-gray-600">{{ $entidade->responsavel_cargo }}</dd></div>
                            @endif
                            @endif
                        </dl>
                    </div>
                </x-card>
            </div>

            <div class="space-y-4 lg:col-span-4">
                <x-card title="Estatísticas" icon="chart-bar">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-alert-primary">{{ $entidade->contatos()->count() }}</p>
                            <p class="text-xs text-gray-500">Contatos</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-green-600">{{ $entidade->encontros()->count() }}</p>
                            <p class="text-xs text-gray-500">Encontros</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-amber-500">{{ $entidade->encontrosFuturos()->count() }}</p>
                            <p class="text-xs text-gray-500">Agendados</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-cyan-600">{{ $entidade->encontrosRealizados()->count() }}</p>
                            <p class="text-xs text-gray-500">Realizados</p>
                        </div>
                    </div>
                </x-card>

                <x-card title="Ações Rápidas" icon="bolt">
                    <div class="flex flex-col gap-2">
                        <x-button href="{{ route('encontros.create', ['entidade_id' => $entidade->id]) }}" variant="primary" size="sm">
                            <i class="fas fa-calendar-plus"></i> Novo Encontro
                        </x-button>
                        <x-button href="{{ route('contatos-entidades.create', ['entidade_id' => $entidade->id]) }}" variant="success" size="sm">
                            <i class="fas fa-user-plus"></i> Novo Contato
                        </x-button>
                        <x-button href="{{ route('encontros.por-entidade', $entidade) }}" variant="info" size="sm">
                            <i class="fas fa-list"></i> Ver Encontros
                        </x-button>
                        <x-button href="{{ route('contatos-entidades.por-entidade', $entidade) }}" variant="warning" size="sm">
                            <i class="fas fa-address-book"></i> Ver Contatos
                        </x-button>
                    </div>
                </x-card>

                <x-card title="Status" icon="chart-pie">
                    <div class="flex items-center gap-2">
                        <x-badge variant="{{ $entidade->status_color }}">{{ ucfirst($entidade->status) }}</x-badge>
                        <span class="text-xs text-gray-500">Status atual</span>
                    </div>
                    @if($entidade->parceiro_strategico)
                    <div class="mt-2 flex items-center gap-2">
                        <x-badge variant="warning"><i class="fas fa-star"></i> Estratégico</x-badge>
                        <span class="text-xs text-gray-500">Parceiro estratégico</span>
                    </div>
                    @endif
                </x-card>
            </div>
        </div>

        <div class="mt-6">
            <x-card>
                <x-slot:header>
                    <h4 class="flex items-center gap-2 font-semibold text-gray-800">
                        <i class="fas fa-address-book text-alert-primary"></i>
                        Contatos da Entidade
                    </h4>
                </x-slot:header>
                <x-slot:actions>
                    <x-button href="{{ route('contatos-entidades.create', ['entidade_id' => $entidade->id]) }}" variant="success" size="sm">
                        <i class="fas fa-plus"></i> Novo Contato
                    </x-button>
                </x-slot:actions>

                @if($entidade->contatos()->count() > 0)
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th class="px-3 py-2 font-semibold text-gray-700">Nome</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Cargo</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Telefone</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Email</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Principal</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                            </tr>
                        </x-slot:head>
                        @foreach($entidade->contatos()->orderBy('contato_principal', 'desc')->orderBy('nome')->get() as $contato)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">
                                    <strong class="text-gray-900">{{ $contato->nome }}</strong>
                                    @if($contato->departamento)
                                        <br><span class="text-sm text-gray-500">{{ $contato->departamento }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-gray-600">{{ $contato->cargo ?? 'N/A' }}</td>
                                <td class="px-3 py-2 text-sm text-gray-600">
                                    @if($contato->telefone_formatado)
                                        <i class="fas fa-phone text-gray-400"></i> {{ $contato->telefone_formatado }}
                                    @endif
                                    @if($contato->celular_formatado)
                                        <br><i class="fas fa-mobile-alt text-gray-400"></i> {{ $contato->celular_formatado }}
                                    @endif
                                </td>
                                <td class="px-3 py-2">
                                    @if($contato->email)
                                        <a href="mailto:{{ $contato->email }}" class="text-alert-primary hover:underline">{{ $contato->email }}</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-3 py-2">
                                    @if($contato->contato_principal)
                                        <x-badge variant="success">Principal</x-badge>
                                    @endif
                                </td>
                                <td class="px-3 py-2">
                                    <div class="flex gap-1">
                                        <x-button href="{{ route('contatos-entidades.show', $contato) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                                        <x-button href="{{ route('contatos-entidades.edit', $contato) }}" variant="warning" size="sm"><i class="fas fa-edit"></i></x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @else
                    <div class="py-8 text-center">
                        <i class="fas fa-address-book mb-3 text-4xl text-gray-300"></i>
                        <p class="text-gray-500">Nenhum contato cadastrado para esta entidade.</p>
                        <div class="mt-3">
                            <x-button href="{{ route('contatos-entidades.create', ['entidade_id' => $entidade->id]) }}" variant="success">
                                <i class="fas fa-plus"></i> Adicionar Primeiro Contato
                            </x-button>
                        </div>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="mt-6">
            <x-card>
                <x-slot:header>
                    <h4 class="flex items-center gap-2 font-semibold text-gray-800">
                        <i class="fas fa-calendar-alt text-alert-primary"></i>
                        Encontros Recentes
                    </h4>
                </x-slot:header>
                <x-slot:actions>
                    <x-button href="{{ route('encontros.create', ['entidade_id' => $entidade->id]) }}" variant="primary" size="sm">
                        <i class="fas fa-plus"></i> Novo Encontro
                    </x-button>
                </x-slot:actions>

                @if($entidade->encontros()->count() > 0)
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th class="px-3 py-2 font-semibold text-gray-700">Data</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Título</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Tipo</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Status</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Responsável</th>
                                <th class="px-3 py-2 font-semibold text-gray-700">Ações</th>
                            </tr>
                        </x-slot:head>
                        @foreach($entidade->encontros()->with('user')->orderBy('data_encontro', 'desc')->limit(5)->get() as $encontro)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">
                                    <strong class="text-gray-900">{{ $encontro->data_formatada }}</strong>
                                    @if($encontro->hora_formatada)
                                        <br><span class="text-sm text-gray-500">{{ $encontro->hora_formatada }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-gray-600">{{ $encontro->titulo }}</td>
                                <td class="px-3 py-2"><x-badge variant="info">{{ $encontro->tipo_label }}</x-badge></td>
                                <td class="px-3 py-2">
                                    <x-badge variant="{{ $encontro->status_color }}">{{ $encontro->status_label }}</x-badge>
                                </td>
                                <td class="px-3 py-2 text-gray-600">{{ $encontro->user->name }}</td>
                                <td class="px-3 py-2">
                                    <div class="flex gap-1">
                                        <x-button href="{{ route('encontros.show', $encontro) }}" variant="info" size="sm"><i class="fas fa-eye"></i></x-button>
                                        <x-button href="{{ route('encontros.edit', $encontro) }}" variant="warning" size="sm"><i class="fas fa-edit"></i></x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                    <div class="mt-4 text-center">
                        <x-button href="{{ route('encontros.por-entidade', $entidade) }}" variant="outline-primary" size="sm">
                            <i class="fas fa-list"></i> Ver Todos os Encontros
                        </x-button>
                    </div>
                @else
                    <div class="py-8 text-center">
                        <i class="fas fa-calendar-alt mb-3 text-4xl text-gray-300"></i>
                        <p class="text-gray-500">Nenhum encontro registrado para esta entidade.</p>
                        <div class="mt-3">
                            <x-button href="{{ route('encontros.create', ['entidade_id' => $entidade->id]) }}" variant="primary">
                                <i class="fas fa-plus"></i> Agendar Primeiro Encontro
                            </x-button>
                        </div>
                    </div>
                @endif
            </x-card>
        </div>
    </x-card>
</div>
@endsection
