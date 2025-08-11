<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Personalizado - ALERT</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .filtros {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .filtros h3 {
            margin: 0 0 10px 0;
            color: #007bff;
            font-size: 14px;
        }
        
        .filtros-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .filtro-item {
            margin-bottom: 5px;
        }
        
        .filtro-label {
            font-weight: bold;
            color: #555;
        }
        
        .estatisticas {
            margin-bottom: 20px;
        }
        
        .estatisticas h3 {
            color: #007bff;
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .stat-item {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            font-size: 10px;
            color: #666;
        }
        
        .dados {
            margin-bottom: 20px;
        }
        
        .dados h3 {
            color: #007bff;
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 10px;
        }
        
        th {
            background: #007bff;
            color: white;
            font-weight: bold;
        }
        
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pendente { background: #ffc107; color: #000; }
        .status-em_andamento { background: #17a2b8; color: white; }
        .status-concluido { background: #28a745; color: white; }
        .status-cancelado { background: #dc3545; color: white; }
        .status-recusado { background: #6c757d; color: white; }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .grafico-info {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .grafico-info h4 {
            margin: 0 0 5px 0;
            color: #007bff;
            font-size: 12px;
        }
        
        .grafico-info p {
            margin: 0;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sistema ALERT</h1>
        <p><strong>Relatório Personalizado</strong></p>
        <p>Gerado em: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    @if(!empty($filtros))
    <div class="filtros">
        <h3>Filtros Aplicados</h3>
        <div class="filtros-grid">
            @if(isset($filtros['fontes']))
            <div class="filtro-item">
                <span class="filtro-label">Fontes:</span>
                <span>{{ implode(', ', $filtros['fontes']) }}</span>
            </div>
            @endif
            
            @if(isset($filtros['periodo_inicio']))
            <div class="filtro-item">
                <span class="filtro-label">Período:</span>
                <span>{{ $filtros['periodo_inicio'] }} até {{ $filtros['periodo_fim'] ?? 'Atual' }}</span>
            </div>
            @endif
            
            @if(isset($filtros['bairros']))
            <div class="filtro-item">
                <span class="filtro-label">Bairros:</span>
                <span>{{ implode(', ', $filtros['bairros']) }}</span>
            </div>
            @endif
            
            @if(isset($filtros['status']))
            <div class="filtro-item">
                <span class="filtro-label">Status:</span>
                <span>{{ implode(', ', $filtros['status']) }}</span>
            </div>
            @endif
            
            @if(isset($filtros['apoiadores']))
            <div class="filtro-item">
                <span class="filtro-label">Apoiadores:</span>
                <span>{{ implode(', ', $filtros['apoiadores']) }}</span>
            </div>
            @endif
            
            @if(isset($filtros['search']))
            <div class="filtro-item">
                <span class="filtro-label">Busca:</span>
                <span>{{ $filtros['search'] }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    @if(!empty($estatisticas))
    <div class="estatisticas">
        <h3>Estatísticas Gerais</h3>
        <div class="stats-grid">
            @foreach($estatisticas as $stat)
            <div class="stat-item">
                <div class="stat-value">{{ $stat['valor'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(!empty($dados))
    <div class="dados">
        <h3>Dados do Relatório</h3>
        
        @foreach($dados as $fonte => $items)
        <div class="page-break"></div>
        <h4>{{ ucfirst($fonte) }} ({{ count($items) }} registros)</h4>
        
        @if($fonte === 'processos')
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Subtipo</th>
                    <th>Título</th>
                    <th>Bairro</th>
                    <th>Status</th>
                    <th>Fase</th>
                    <th>Responsável</th>
                    <th>Criado em</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ ucfirst($item['subtipo']) }}</td>
                    <td>{{ $item['titulo'] }}</td>
                    <td>{{ $item['bairro'] }}</td>
                    <td><span class="status-badge status-{{ $item['status'] }}">{{ ucfirst(str_replace('_', ' ', $item['status'])) }}</span></td>
                    <td>{{ ucfirst(str_replace('_', ' ', $item['fase'])) }}</td>
                    <td>{{ $item['responsavel'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @elseif($fonte === 'projetos')
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Título</th>
                    <th>Bairro</th>
                    <th>Status</th>
                    <th>Responsável</th>
                    <th>Progresso</th>
                    <th>Criado em</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ ucfirst($item['tipo']) }}</td>
                    <td>{{ $item['titulo'] }}</td>
                    <td>{{ $item['bairro'] }}</td>
                    <td><span class="status-badge status-{{ $item['status'] }}">{{ ucfirst(str_replace('_', ' ', $item['status'])) }}</span></td>
                    <td>{{ $item['responsavel'] }}</td>
                    <td>{{ $item['percentual_conclusao'] ?? 0 }}%</td>
                    <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @elseif($fonte === 'apoiadores')
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>Bairro</th>
                    <th>Status</th>
                    <th>Pontuação</th>
                    <th>Cadastrado em</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ $item['nome'] }}</td>
                    <td>{{ $item['telefone'] }}</td>
                    <td>{{ $item['bairro'] }}</td>
                    <td><span class="status-badge status-{{ $item['status'] }}">{{ ucfirst($item['status']) }}</span></td>
                    <td>{{ $item['pontuacao'] ?? 0 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Bairro</th>
                    <th>Status</th>
                    <th>Responsável</th>
                    <th>Criado em</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ $item['titulo'] ?? $item['nome'] ?? 'N/A' }}</td>
                    <td>{{ $item['bairro'] ?? 'N/A' }}</td>
                    <td><span class="status-badge status-{{ $item['status'] ?? 'pendente' }}">{{ ucfirst(str_replace('_', ' ', $item['status'] ?? 'pendente')) }}</span></td>
                    <td>{{ $item['responsavel'] ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @endforeach
    </div>
    @endif

    @if(!empty($graficos))
    <div class="page-break"></div>
    <div class="dados">
        <h3>Análise Gráfica</h3>
        
        @foreach($graficos as $grafico)
        <div class="grafico-info">
            <h4>{{ $grafico['titulo'] }}</h4>
            <p><strong>Tipo:</strong> {{ $grafico['tipo'] }}</p>
            <p><strong>Descrição:</strong> {{ $grafico['descricao'] }}</p>
            <p><strong>Dados:</strong> {{ json_encode($grafico['dados']) }}</p>
        </div>
        @endforeach
    </div>
    @endif

    <div class="footer">
        <p><strong>Sistema ALERT</strong> - Relatório gerado automaticamente</p>
        <p>Página {{ $pagina ?? 1 }} de {{ $total_paginas ?? 1 }}</p>
    </div>
</body>
</html> 