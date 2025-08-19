@extends('layouts.app')

@section('title', 'Teste da Sidebar com Accordions')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-test-tube me-2"></i>Teste da Sidebar com Accordions</h4>
                </div>
                <div class="card-body">
                    <h5>Instruções de Teste:</h5>
                    <ol>
                        <li>Verifique se a sidebar está sendo exibida corretamente</li>
                        <li>Teste se os accordions estão funcionando (clique nos títulos das seções)</li>
                        <li>Verifique se o primeiro accordion (Gestão de Pessoas e Comunidade) está expandido por padrão</li>
                        <li>Teste se os links dentro dos accordions estão funcionando</li>
                        <li>Teste se a sidebar colapsa/expande corretamente</li>
                        <li>Verifique se os estilos estão consistentes com o tema</li>
                    </ol>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Status:</strong> Se você consegue ver esta página e a sidebar com accordions, a implementação está funcionando!
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Funcionalidades Implementadas</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success me-2"></i>Componente accordion-section criado</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Sidebar convertida para usar accordions</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Estilos CSS personalizados para accordions</li>
                                        <li><i class="fas fa-check text-success me-2"></i>JavaScript para funcionalidade dos accordions</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Suporte para sidebar colapsada</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Primeiro accordion expandido por padrão</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Como Usar</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Para expandir/colapsar uma seção:</strong></p>
                                    <ul>
                                        <li>Clique no título da seção (ex: "Gestão de Pessoas e Comunidade")</li>
                                        <li>O ícone de seta indicará o estado atual</li>
                                        <li>Múltiplas seções podem estar expandidas simultaneamente</li>
                                    </ul>
                                    
                                    <p><strong>Para colapsar a sidebar:</strong></p>
                                    <ul>
                                        <li>Use o botão de toggle no topo da página</li>
                                        <li>Os accordions serão ocultados quando colapsada</li>
                                    </ul>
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
