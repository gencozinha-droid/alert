# 🎨 Guia do Sistema de Cores Inteligente - ALERT

## 📋 Visão Geral

Este sistema de cores foi criado especificamente para o projeto ALERT, aplicando **psicologia das cores** de forma estratégica para maximizar a eficácia da interface e melhorar a experiência do usuário.

## 🧠 Psicologia das Cores Aplicada

### **Tons Quentes (Laranja/Marrom) - ATENÇÃO E ALERTA**
- **#ED8943 (Laranja Coral)**: Usado para ações críticas, alertas e elementos que precisam chamar atenção imediata
- **#875E3A (Marrom Terra)**: Avisos importantes e elementos secundários de destaque
- **#423D3C (Marrom Escuro)**: Destaques secundários e elementos de importância média

### **Tons Azuis - AÇÃO E INTERAÇÃO**
- **#5BA2C7 (Azul Céu)**: Botões principais, links e ações primárias
- **#2E4B5A (Azul Aço)**: Botões secundários e elementos de interface
- **#022E44 (Azul Petróleo)**: Elementos de destaque e navegação principal
- **#2D355C (Azul Noite)**: Estados de hover e interação

### **Tons Neutros - FUNDAMENTOS**
- **#C1C9D1 (Cinza Azulado)**: Fundos suaves e elementos de baixa prioridade
- **#3B3B42 (Cinza Grafite)**: Textos secundários e elementos médios
- **#1F1F1E (Preto Fosco)**: Textos principais e elementos de alta prioridade

## 🚀 Como Usar

### 1. **Incluir o CSS**
```html
<link rel="stylesheet" href="/css/colors.css">
```

### 2. **Classes Utilitárias de Fundo**
```html
<!-- Fundos neutros -->
<div class="bg-neutral-light">Fundo suave</div>
<div class="bg-neutral-dark">Fundo escuro</div>

<!-- Fundos de atenção -->
<div class="bg-attention-primary">Alerta crítico</div>
<div class="bg-attention-secondary">Aviso importante</div>

<!-- Fundos de ação -->
<div class="bg-action-primary">Botão principal</div>
<div class="bg-action-secondary">Botão secundário</div>
```

### 3. **Classes de Texto**
```html
<!-- Textos -->
<p class="text-primary">Texto principal</p>
<p class="text-secondary">Texto secundário</p>
<p class="text-attention">Texto de atenção</p>
<p class="text-action">Texto de ação</p>
```

### 4. **Botões Inteligentes**
```html
<!-- Botão principal (azul) -->
<button class="btn btn-primary">Ação Principal</button>

<!-- Botão de atenção (laranja) -->
<button class="btn btn-attention">Ação Crítica</button>

<!-- Botão secundário (bege) -->
<button class="btn btn-secondary">Ação Secundária</button>
```

### 5. **Cards e Painéis**
```html
<!-- Card padrão -->
<div class="card">
  <h3>Informação</h3>
  <p>Conteúdo do card</p>
</div>

<!-- Card de atenção -->
<div class="card card-attention">
  <h3>Alerta</h3>
  <p>Informação importante</p>
</div>

<!-- Card de ação -->
<div class="card card-action">
  <h3>Ação</h3>
  <p>Informação de ação</p>
</div>
```

### 6. **Estados e Status**
```html
<!-- Status de reclamações -->
<span class="badge status-pending">Pendente</span>
<span class="badge status-active">Ativo</span>
<span class="badge status-critical">Crítico</span>

<!-- Prioridades -->
<span class="badge priority-baixa">Baixa</span>
<span class="badge priority-media">Média</span>
<span class="badge priority-alta">Alta</span>
<span class="badge priority-urgente">Urgente</span>
```

### 7. **Tipos de Usuário**
```html
<!-- Identificação visual por tipo -->
<div class="user-vereador">
  <h4>Vereador</h4>
</div>

<div class="user-assessor">
  <h4>Assessor</h4>
</div>

<div class="user-coordenador">
  <h4>Coordenador</h4>
</div>
```

## 🎯 Casos de Uso Específicos

### **Dashboard Principal**
```html
<!-- Estatísticas principais -->
<div class="card card-action">
  <h3 class="text-primary">Total de Apoiadores</h3>
  <p class="text-attention">1,247</p>
</div>

<!-- Alertas críticos -->
<div class="card card-attention">
  <h3 class="text-inverse">Reclamações Urgentes</h3>
  <p class="text-inverse">5 pendentes</p>
</div>
```

### **Formulários**
```html
<form>
  <label class="form-label">Nome</label>
  <input type="text" class="form-control">
  
  <button type="submit" class="btn btn-primary">Salvar</button>
  <button type="button" class="btn btn-secondary">Cancelar</button>
</form>
```

### **Tabelas**
```html
<table class="table">
  <thead>
    <tr>
      <th>Nome</th>
      <th>Status</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>João Silva</td>
      <td><span class="badge status-active">Ativo</span></td>
      <td><button class="btn btn-attention btn-sm">Editar</button></td>
    </tr>
  </tbody>
</table>
```

## ✨ Animações e Efeitos

### **Hover Effects**
```html
<!-- Elemento que se eleva no hover -->
<div class="card hover-lift">
  <h3>Card Interativo</h3>
</div>

<!-- Elemento que brilha no hover -->
<button class="btn btn-primary hover-glow">
  Botão Brilhante
</button>
```

### **Animações de Entrada**
```html
<!-- Fade in -->
<div class="card fade-in">
  <h3>Card Animado</h3>
</div>

<!-- Slide in da esquerda -->
<div class="card slide-in-left">
  <h3>Card Deslizante</h3>
</div>

<!-- Bounce in -->
<div class="card bounce-in">
  <h3>Card Saltitante</h3>
</div>
```

## 📱 Responsividade

O sistema é totalmente responsivo e se adapta automaticamente a diferentes tamanhos de tela:

```css
@media (max-width: 768px) {
  .card { margin-bottom: 1rem; }
  .btn { width: 100%; margin-bottom: 0.5rem; }
}
```

## 🔧 Personalização

### **Modificar Cores Base**
```css
:root {
  --color-attention-primary: #FF6B35; /* Nova cor laranja */
  --color-action-primary: #4ECDC4;   /* Nova cor azul */
}
```

### **Criar Novas Classes**
```css
.my-custom-button {
  background: var(--gradient-primary);
  color: var(--color-text-inverse);
  border-radius: 25px;
  padding: 15px 30px;
}
```

## 📊 Paleta de Cores Completa

| Cor | Código | Uso |
|-----|--------|-----|
| Cinza Azulado Claro | #C1C9D1 | Fundos suaves |
| Cinza Grafite | #3B3B42 | Textos secundários |
| Marrom Escuro | #423D3C | Destaques secundários |
| Azul Petróleo | #022E44 | Elementos de destaque |
| Marrom Terra | #875E3A | Avisos importantes |
| Azul Aço | #2E4B5A | Botões secundários |
| Azul Marinho | #022E3D | Fundos escuros |
| Bege Claro | #E1D1B3 | Fundos claros |
| Areia Suave | #E6DCC1 | Superfícies |
| Azul Escuro | #2E4356 | Sucesso |
| Bege Médio | #D8C6A7 | Bordas |
| Azul Céu | #5BA2C7 | Ações principais |
| Laranja Coral | #ED8943 | Alertas críticos |
| Preto Fosco | #1F1F1E | Textos principais |
| Azul Noite | #2D355C | Hover states |
| Preto Escuro | #1C1C1E | Fundos escuros |

## 🎨 Exemplos Práticos

### **Dashboard de Vereador**
```html
<div class="container">
  <!-- Header com gradiente escuro -->
  <header class="gradient-dark text-inverse p-4">
    <h1>Dashboard - Vereador</h1>
  </header>
  
  <!-- Cards de estatísticas -->
  <div class="row">
    <div class="col-md-3">
      <div class="card card-action hover-lift">
        <h3 class="text-primary">Apoiadores</h3>
        <p class="text-attention">1,247</p>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="card card-attention hover-lift">
        <h3 class="text-inverse">Reclamações</h3>
        <p class="text-inverse">23</p>
      </div>
    </div>
  </div>
</div>
```

### **Formulário de Reclamação**
```html
<form class="card p-4">
  <h3 class="text-primary mb-3">Nova Reclamação</h3>
  
  <div class="mb-3">
    <label class="form-label">Título</label>
    <input type="text" class="form-control">
  </div>
  
  <div class="mb-3">
    <label class="form-label">Prioridade</label>
    <select class="form-control">
      <option class="priority-baixa">Baixa</option>
      <option class="priority-media">Média</option>
      <option class="priority-alta">Alta</option>
      <option class="priority-urgente">Urgente</option>
    </select>
  </div>
  
  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Salvar</button>
    <button type="button" class="btn btn-secondary">Cancelar</button>
  </div>
</form>
```

## 🚀 Dicas de Implementação

1. **Use as cores de atenção** apenas para elementos que realmente precisam chamar atenção
2. **Mantenha consistência** usando as mesmas classes em elementos similares
3. **Aproveite os gradientes** para criar profundidade visual
4. **Use as animações** para melhorar a experiência do usuário
5. **Teste a acessibilidade** garantindo contraste adequado

## 📝 Notas Importantes

- Todas as cores seguem padrões de acessibilidade WCAG 2.1
- O sistema é compatível com todos os navegadores modernos
- As variáveis CSS permitem fácil personalização
- As animações são otimizadas para performance

---

**Desenvolvido para o projeto ALERT - Sistema de Gestão Política** 🚨
