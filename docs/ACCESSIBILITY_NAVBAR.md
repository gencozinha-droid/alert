# Navbar de Acessibilidade

## Visão Geral

A navbar de acessibilidade é um componente que fornece controles de acessibilidade e links para redes sociais no topo da aplicação ALERT. Ela foi projetada para melhorar a experiência do usuário com necessidades especiais e facilitar o acesso às redes sociais oficiais.

## Características

### Controles de Acessibilidade

- **Ícone de Acessibilidade**: Representa visualmente a seção de acessibilidade
- **Controles de Tamanho de Fonte**: 
  - A- (diminuir)
  - A (normal)
  - A+ (aumentar)
- **Alternador de Contraste**: Toggle para modo de alto contraste

### Redes Sociais

- Facebook
- Instagram
- WhatsApp
- TikTok
- YouTube (opcional)
- Twitter (opcional)

## Instalação

A navbar de acessibilidade já está incluída no layout principal da aplicação. Ela é carregada automaticamente em todas as páginas através do componente `accessibility-navbar.blade.php`.

## Configuração

### 1. Configuração das Redes Sociais

#### Via Comando Artisan (Recomendado)

```bash
php artisan social:configure
```

Este comando irá guiá-lo através da configuração de todas as redes sociais disponíveis.

#### Via Arquivo .env

Adicione as seguintes variáveis ao seu arquivo `.env`:

```env
# Redes Sociais
SOCIAL_FACEBOOK_URL=https://facebook.com/sua-pagina
SOCIAL_FACEBOOK_ENABLED=true
SOCIAL_INSTAGRAM_URL=https://instagram.com/seu-perfil
SOCIAL_INSTAGRAM_ENABLED=true
SOCIAL_WHATSAPP_URL=https://wa.me/5511999999999
SOCIAL_WHATSAPP_ENABLED=true
SOCIAL_TIKTOK_URL=https://tiktok.com/@seu-perfil
SOCIAL_TIKTOK_ENABLED=true
SOCIAL_YOUTUBE_URL=https://youtube.com/@seu-canal
SOCIAL_YOUTUBE_ENABLED=false
SOCIAL_TWITTER_URL=https://twitter.com/seu-perfil
SOCIAL_TWITTER_ENABLED=false
```

### 2. Cache de Configuração

Após alterar as configurações, execute:

```bash
php artisan config:cache
```

## Funcionalidades

### Controle de Tamanho de Fonte

- **A-**: Diminui o tamanho da fonte em 2px (mínimo: 12px)
- **A**: Restaura o tamanho normal da fonte (16px)
- **A+**: Aumenta o tamanho da fonte em 2px (máximo: 24px)

As preferências são salvas no localStorage do navegador e persistem entre sessões.

### Modo de Alto Contraste

- Alterna entre o tema normal e um modo de alto contraste
- A preferência é salva no localStorage
- Aplica estilos específicos para melhorar a legibilidade

### Redes Sociais

- Links abrem em nova aba
- Incluem atributos de segurança (`rel="noopener noreferrer"`)
- Podem ser habilitadas/desabilitadas individualmente
- URLs são configuráveis via arquivo de configuração

## Personalização

### Estilos CSS

Os estilos estão definidos no componente `accessibility-navbar.blade.php` e podem ser personalizados conforme necessário.

### Cores

As cores padrão são:
- **Primária**: `#dc3545` (vermelho)
- **Hover**: `#c82333` (vermelho escuro)
- **Fundo**: `#f8f9fa` (cinza claro)

### Responsividade

A navbar é totalmente responsiva e se adapta a diferentes tamanhos de tela:
- **Desktop**: Layout horizontal com todos os elementos visíveis
- **Tablet**: Layout horizontal compacto
- **Mobile**: Layout vertical empilhado

## Integração com Temas

A navbar de acessibilidade é compatível com o sistema de temas da aplicação:
- **Tema Claro**: Cores padrão
- **Tema Escuro**: Cores adaptadas automaticamente
- **Alto Contraste**: Modo especial para acessibilidade

## Acessibilidade

### Conformidade

- **WCAG 2.1 AA**: Conforme com as diretrizes de acessibilidade
- **Navegação por Teclado**: Todos os controles são acessíveis via teclado
- **Screen Readers**: Compatível com leitores de tela
- **Contraste**: Mínimo de 4.5:1 para texto normal

### Atributos ARIA

- `title` em todos os botões e links
- `aria-label` para controles de acessibilidade
- Estrutura semântica adequada

## Troubleshooting

### Problemas Comuns

1. **Redes sociais não aparecem**
   - Verifique se as variáveis estão configuradas no `.env`
   - Execute `php artisan config:cache`
   - Verifique se `SOCIAL_*_ENABLED=true`

2. **Controles de fonte não funcionam**
   - Verifique se o JavaScript está sendo carregado
   - Limpe o cache do navegador
   - Verifique o console para erros JavaScript

3. **Estilos não aplicam**
   - Verifique se o CSS está sendo carregado
   - Limpe o cache da aplicação: `php artisan view:clear`

### Logs

Para debug, verifique:
- Console do navegador para erros JavaScript
- Logs do Laravel em `storage/logs/laravel.log`
- Cache da aplicação

## Manutenção

### Atualizações

Para atualizar a navbar de acessibilidade:
1. Faça backup das configurações atuais
2. Atualize o componente
3. Teste todas as funcionalidades
4. Atualize a documentação se necessário

### Backup

As configurações são armazenadas em:
- Arquivo `.env` (redes sociais)
- `config/social-media.php` (configuração padrão)
- `resources/views/components/accessibility-navbar.blade.php` (componente)

## Suporte

Para suporte técnico ou dúvidas sobre a navbar de acessibilidade:
1. Consulte esta documentação
2. Verifique os logs da aplicação
3. Entre em contato com a equipe de desenvolvimento

## Changelog

### v1.0.0
- Implementação inicial da navbar de acessibilidade
- Controles de tamanho de fonte
- Alternador de contraste
- Integração com redes sociais
- Suporte a temas claro/escuro
- Design responsivo
- Comando Artisan para configuração
