# 🚨 ALERT - Sistema de Gestão Política

Sistema completo de gestão política e comunicação estratégica para vereadores e suas equipes, desenvolvido em Laravel com Bootstrap 5.

## 📋 Visão Geral

O ALERT é uma plataforma integrada que oferece:

- **Gestão de Apoiadores**: Cadastro completo com documentos e histórico
- **Controle de Reclamações**: Sistema de pontuação e acompanhamento
- **Gestão de Demandas**: Priorização e calendário integrado
- **Comunicação Personalizada**: IA para geração de mensagens
- **Monitoramento de Engajamento**: Redes sociais e interações
- **Central de Links Úteis**: Portais públicos e secretarias
- **Dashboard Inteligente**: Indicadores e relatórios em tempo real

## 🏗️ Arquitetura do Sistema

### Módulos Principais

| Módulo | Função | Tecnologias |
|--------|--------|-------------|
| **Autenticação** | Login via modal, controle de acesso | Laravel Auth, Bootstrap Modal |
| **Dashboard** | Indicadores e gráficos | Chart.js, Bootstrap Cards |
| **Apoiadores** | CRUD com upload de documentos | Laravel Eloquent, File Storage |
| **Reclamações** | Sistema de status e pontuação | Workflow, Logs de Status |
| **Demandas** | Priorização e calendário | FullCalendar, Drag & Drop |
| **Comunicação** | IA para mensagens personalizadas | API Integration, Templates |
| **Engajamento** | Monitoramento de redes sociais | APIs Sociais, Analytics |
| **Portais Públicos** | Links úteis organizados | CRUD, Categorização |
| **Secretarias** | Contatos e informações locais | Accordion, Busca Dinâmica |
| **Relatórios** | Exportação e gráficos | PDF, Excel, Chart.js |

### Estrutura de Banco de Dados

#### Tabelas Principais

```sql
-- Usuários da equipe
users (id, name, email, password, cargo, telefone, ativo)

-- Base de apoiadores
apoiadores (id, nome, email, telefone, endereco, bairro, cidade, estado, cep, data_nascimento, responsavel_id, observacoes, ativo)

-- Documentos anexados
documentos (id, apoiador_id, nome, caminho, tipo, tamanho)

-- Reclamações com pontuação
reclamacoes (id, apoiador_id, titulo, descricao, status, descricao_atendimento, responsavel, comentario_status, pontuacao)

-- Logs de status das reclamações
reclamacao_status_logs (id, reclamacao_id, status_anterior, status_novo, comentario, atualizado_por)

-- Demandas e prioridades
demandas (id, titulo, descricao, prioridade, status, responsavel_id, prazo)

-- Engajamento em redes sociais
engajamentos (id, apoiador_id, rede_social, tipo_interacao, tempo_resposta, devolutiva)

-- Portais públicos
gov_links (id, title, url, category, description, visible)

-- Secretarias e órgãos
secretarias_orgaos (id, nome, categoria, url, telefone, email, descricao, sub_orgao, ativo)
```

## 🚀 Instalação e Configuração

### Pré-requisitos

- PHP 8.1+
- Composer
- MySQL 8.0+ ou PostgreSQL
- Node.js 16+ (para assets)

### Passos de Instalação

1. **Clone o repositório**
```bash
git clone https://github.com/seu-usuario/alert.git
cd alert
```

2. **Instale as dependências PHP**
```bash
composer install
```

3. **Instale as dependências JavaScript**
```bash
npm install
```

4. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure o banco de dados no .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alert_db
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

6. **Execute as migrations**
```bash
php artisan migrate
```

7. **Execute os seeders (opcional)**
```bash
php artisan db:seed
```

8. **Compile os assets**
```bash
npm run build
```

9. **Configure o storage**
```bash
php artisan storage:link
```

10. **Inicie o servidor**
```bash
php artisan serve
```

## 🎨 Interface e Design

### Tema e Cores

- **Cores Principais**: Tons de azul (#1e3a8a, #3b82f6)
- **Framework**: Bootstrap 5.3.0
- **Ícones**: Font Awesome 6.4.0
- **Gráficos**: Chart.js 4.3.0
- **Calendário**: FullCalendar 6.1.8

### Componentes Principais

#### Sidebar com Widget do Clima
```html
<div class="weather-widget">
    <h6><i class="fas fa-cloud-sun me-2"></i>Clima Local</h6>
    <div id="weather-info">
        <!-- Dados do clima em tempo real -->
    </div>
</div>
```

#### Cards de Estatísticas
```html
<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h6 class="text-white-50 mb-1">Total Apoiadores</h6>
            <h2 class="mb-0 text-white">{{ number_format($totalApoiadores) }}</h2>
        </div>
        <div class="text-white-50">
            <i class="fas fa-users fa-2x"></i>
        </div>
    </div>
</div>
```

## 🔧 Funcionalidades Detalhadas

### 1. Sistema de Autenticação

- **Login via Modal**: Interface moderna e responsiva
- **Controle de Acesso**: Middleware de autenticação
- **Sessões Seguras**: Regeneração de tokens

### 2. Gestão de Apoiadores

- **CRUD Completo**: Create, Read, Update, Delete
- **Upload de Documentos**: Múltiplos arquivos
- **Busca Avançada**: Filtros por nome, email, bairro
- **Histórico de Interações**: Timeline de atividades

### 3. Sistema de Reclamações

- **Status Workflow**: Aberto → Em Andamento → Feito/Impossível/Cancelado
- **Sistema de Pontuação**: 
  - Feito: +10 pontos
  - Impossível: 0 pontos
  - Cancelado: -5 pontos
- **Logs de Status**: Histórico completo de mudanças
- **Comentários**: Observações em cada alteração

### 4. Controle de Demandas

- **Priorização**: Baixa, Média, Alta, Urgente
- **Atribuição de Responsáveis**: Usuários da equipe
- **Calendário Integrado**: Visualização em FullCalendar
- **Prazos**: Controle de deadlines
- **Notificações**: Alertas para prazos

### 5. Comunicação Personalizada

- **Integração com IA**: Geração automática de mensagens
- **Templates**: Modelos pré-definidos
- **Calendário Nacional**: Feriados e eventos
- **Dados Locais**: Clima e curiosidades
- **Segmentação**: Envio por grupos

### 6. Monitoramento de Engajamento

- **Redes Sociais**: WhatsApp, Facebook, Instagram
- **Métricas**: Tempo de resposta, devolutivas
- **Análise de Sentimento**: Positivo, neutro, negativo
- **Relatórios**: Gráficos e estatísticas

### 7. Central de Links Úteis

- **Portais Públicos**: Links organizados por categoria
- **Secretarias**: Contatos e informações
- **Busca Rápida**: Filtros dinâmicos
- **Configuração**: Interface administrativa

## 📊 Dashboard e Relatórios

### Indicadores Principais

- Total de apoiadores
- Reclamações por status
- Demandas por prioridade
- Engajamento por rede social
- Tempo médio de resposta

### Gráficos Disponíveis

- **Pizza**: Reclamações por status
- **Barras**: Demandas por prioridade
- **Linha**: Evolução do engajamento
- **Dispersão**: Tempo vs. Satisfação

## 🔌 Integrações

### APIs Externas

- **Clima**: OpenWeatherMap ou similar
- **IA**: OpenAI GPT ou similar
- **Redes Sociais**: APIs oficiais (WhatsApp Business, Facebook, Instagram)
- **Calendário**: Google Calendar API

### Configuração de APIs

```env
# OpenAI
OPENAI_API_KEY=sua_chave_aqui

# Weather API
WEATHER_API_KEY=sua_chave_aqui

# WhatsApp Business API
WHATSAPP_API_KEY=sua_chave_aqui
```

## 🛠️ Desenvolvimento

### Estrutura de Arquivos

```
alert/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/LoginController.php
│   │   ├── DashboardController.php
│   │   ├── ApoiadorController.php
│   │   ├── ReclamacaoController.php
│   │   └── ...
│   ├── Models/
│   │   ├── User.php
│   │   ├── Apoiador.php
│   │   ├── Reclamacao.php
│   │   └── ...
│   └── ...
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/app.blade.php
│       ├── dashboard/
│       ├── apoiadores/
│       └── ...
├── routes/
│   └── web.php
└── ...
```

### Comandos Úteis

```bash
# Criar novo controller
php artisan make:controller NomeController

# Criar nova migration
php artisan make:migration create_nome_table

# Criar novo model
php artisan make:model NomeModel

# Executar migrations
php artisan migrate

# Reverter migrations
php artisan migrate:rollback

# Popular banco com dados de teste
php artisan db:seed

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 🚀 Deploy

### Produção

1. **Configure o servidor web** (Apache/Nginx)
2. **Configure o banco de dados** de produção
3. **Execute as migrations**
4. **Configure as variáveis de ambiente**
5. **Otimize o Laravel**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Docker (Opcional)

```dockerfile
FROM php:8.1-fpm

# Instalar dependências
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Instalar extensões PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copiar código
COPY . /var/www/html

# Instalar dependências
RUN composer install --no-dev --optimize-autoloader

# Configurar permissões
RUN chown -R www-data:www-data /var/www/html
```

## 📝 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## 🤝 Contribuição

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📞 Suporte

Para suporte e dúvidas:

- **Email**: suporte@alert.com
- **Documentação**: [docs.alert.com](https://docs.alert.com)
- **Issues**: [GitHub Issues](https://github.com/seu-usuario/alert/issues)

## 🔄 Roadmap

### Versão 1.1
- [ ] Integração completa com APIs de redes sociais
- [ ] Sistema de notificações push
- [ ] App mobile nativo

### Versão 1.2
- [ ] IA avançada para análise de sentimento
- [ ] Integração com sistemas de protocolo
- [ ] Módulo de eventos e mobilização

### Versão 2.0
- [ ] Multi-tenancy
- [ ] API pública
- [ ] Integração com sistemas eleitorais

---

**ALERT** - Transformando a gestão política através da tecnologia 🚨 