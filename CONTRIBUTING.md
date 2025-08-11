# Guia de Contribuição

Obrigado por considerar contribuir com o projeto ALERT! Este documento fornece diretrizes para contribuições.

## Como Contribuir

### 1. Fork e Clone

1. Faça um fork do repositório
2. Clone seu fork localmente:
```bash
git clone https://github.com/seu-usuario/alert.git
cd alert
```

### 2. Configuração do Ambiente

1. Instale as dependências:
```bash
make install
```

2. Configure o ambiente:
```bash
make setup
```

3. Configure o banco de dados no arquivo `.env`

4. Execute as migrations:
```bash
php artisan migrate
```

### 3. Desenvolvimento

1. Crie uma branch para sua feature:
```bash
git checkout -b feature/nova-funcionalidade
```

2. Faça suas alterações seguindo as convenções de código

3. Teste suas alterações:
```bash
make test
```

4. Commit suas mudanças:
```bash
git commit -m "feat: adiciona nova funcionalidade"
```

5. Push para sua branch:
```bash
git push origin feature/nova-funcionalidade
```

### 4. Pull Request

1. Abra um Pull Request no GitHub
2. Descreva suas alterações detalhadamente
3. Aguarde a revisão da equipe

## Convenções de Código

### PHP (Laravel)

- Use PSR-12 para formatação
- Nomes de classes em PascalCase
- Nomes de métodos em camelCase
- Nomes de variáveis em camelCase
- Use type hints sempre que possível
- Documente métodos públicos

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $users = User::paginate(15);
        
        return view('users.index', compact('users'));
    }
}
```

### JavaScript

- Use ES6+ features
- Use camelCase para variáveis e funções
- Use PascalCase para classes
- Use const/let ao invés de var
- Use arrow functions quando apropriado

```javascript
const formatDate = (date) => {
    return moment(date).format('DD/MM/YYYY');
};

class AlertComponent {
    constructor() {
        this.init();
    }
    
    init() {
        // initialization code
    }
}
```

### CSS/SCSS

- Use kebab-case para classes
- Use variáveis CSS para cores e espaçamentos
- Mantenha especificidade baixa
- Use flexbox/grid para layouts

```css
.alert-card {
    background-color: var(--primary-blue);
    border-radius: 0.75rem;
    padding: 1.5rem;
}
```

## Estrutura de Commits

Use o padrão [Conventional Commits](https://www.conventionalcommits.org/):

- `feat`: Nova funcionalidade
- `fix`: Correção de bug
- `docs`: Documentação
- `style`: Formatação de código
- `refactor`: Refatoração
- `test`: Testes
- `chore`: Tarefas de manutenção

Exemplos:
```
feat: adiciona sistema de notificações
fix: corrige bug no login
docs: atualiza README
style: formata código PHP
```

## Testes

### Executar Testes

```bash
# Todos os testes
make test

# Testes específicos
php artisan test --filter=UserTest

# Testes com coverage
php artisan test --coverage
```

### Escrever Testes

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class UserTest extends TestCase
{
    public function test_user_can_login(): void
    {
        $user = User::factory()->create();
        
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password'
        ]);
        
        $response->assertRedirect('/dashboard');
    }
}
```

## Documentação

### Atualizar Documentação

1. Mantenha o README.md atualizado
2. Documente novas funcionalidades
3. Atualize o CHANGELOG.md
4. Adicione comentários em código complexo

### Comentários de Código

```php
/**
 * Gera mensagem personalizada usando IA
 * 
 * @param array $data Dados para personalização
 * @param string $template Template base
 * @return string Mensagem gerada
 */
public function generatePersonalizedMessage(array $data, string $template): string
{
    // Implementation
}
```

## Revisão de Código

### Checklist

- [ ] Código segue as convenções
- [ ] Testes passam
- [ ] Documentação atualizada
- [ ] Não há vulnerabilidades de segurança
- [ ] Performance adequada
- [ ] Acessibilidade considerada

### Processo de Revisão

1. Self-review antes do PR
2. Revisão por pelo menos um membro da equipe
3. Correções se necessário
4. Aprovação e merge

## Reportar Bugs

### Template de Bug Report

```markdown
**Descrição do Bug**
Descrição clara e concisa do bug.

**Passos para Reproduzir**
1. Vá para '...'
2. Clique em '...'
3. Role até '...'
4. Veja o erro

**Comportamento Esperado**
Descrição do que deveria acontecer.

**Screenshots**
Se aplicável, adicione screenshots.

**Ambiente**
- OS: [ex: Windows 10]
- Browser: [ex: Chrome 91]
- Versão: [ex: 1.0.0]

**Informações Adicionais**
Qualquer contexto adicional.
```

## Sugerir Funcionalidades

### Template de Feature Request

```markdown
**Problema que a funcionalidade resolve**
Descrição clara do problema.

**Solução proposta**
Descrição da solução.

**Alternativas consideradas**
Outras soluções consideradas.

**Contexto adicional**
Qualquer contexto adicional.
```

## Licença

Ao contribuir, você concorda que suas contribuições serão licenciadas sob a mesma licença do projeto (MIT).

## Contato

- **Email**: suporte@alert.com
- **Issues**: [GitHub Issues](https://github.com/seu-usuario/alert/issues)
- **Discord**: [Link do servidor]

---

Obrigado por contribuir com o ALERT! 🚨 