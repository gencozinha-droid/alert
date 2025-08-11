# 📋 Padrões de Código - ALERT

## 🎯 **Objetivo**

Este documento define os padrões de código que devem ser seguidos em todo o projeto ALERT para garantir consistência, legibilidade e manutenibilidade.

---

## 📁 **Estrutura de Arquivos**

### **Convenções de Nomenclatura**

#### **Controllers**
```php
// ✅ Correto
class ProcessoController extends Controller
class ApoiadorController extends Controller
class MapeamentoController extends Controller

// ❌ Incorreto
class processoController extends Controller
class Processo_Controller extends Controller
```

#### **Models**
```php
// ✅ Correto
class Processo extends Model
class Apoiador extends Model
class Bairro extends Model

// ❌ Incorreto
class processo extends Model
class ProcessoModel extends Model
```

#### **Migrations**
```php
// ✅ Correto
2025_01_15_100000_create_processos_table.php
2025_01_15_110000_create_apoiadores_table.php

// ❌ Incorreto
create_processos_table.php
processos_migration.php
```

#### **Views (Blade)**
```php
// ✅ Correto
processos/index.blade.php
processos/create.blade.php
processos/show.blade.php

// ❌ Incorreto
processos/index.php
processos/create.blade
```

---

## 🏗️ **Arquitetura e Organização**

### **Estrutura de Diretórios**
```
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Services/
├── Repositories/
└── Resources/
```

### **Separação de Responsabilidades**

#### **Controllers**
- ✅ Apenas lógica de roteamento e validação
- ✅ Delegate lógica de negócio para Services
- ✅ Use Form Requests para validação
- ✅ Retorne Resources para APIs

```php
// ✅ Exemplo Correto
class ProcessoController extends Controller
{
    public function store(StoreProcessoRequest $request, ProcessoService $service)
    {
        $processo = $service->create($request->validated());
        
        return new ProcessoResource($processo);
    }
}
```

#### **Services**
- ✅ Contém lógica de negócio
- ✅ Interage com Models e Repositories
- ✅ Não depende de Controllers

```php
// ✅ Exemplo Correto
class ProcessoService
{
    public function create(array $data): Processo
    {
        $processo = Processo::create($data);
        
        if (isset($data['comentario_inicial'])) {
            $processo->addComentario($data['comentario_inicial']);
        }
        
        return $processo;
    }
}
```

---

## 📝 **Convenções de Código**

### **PHP Standards (PSR-12)**

#### **Indentação**
```php
// ✅ Correto - 4 espaços
class ProcessoController
{
    public function index()
    {
        $processos = Processo::all();
        
        return view('processos.index', compact('processos'));
    }
}
```

#### **Nomenclatura de Variáveis**
```php
// ✅ Correto
$processos = Processo::all();
$estatisticas = ['total' => 100];
$apoiador = Apoiador::find(1);

// ❌ Incorreto
$Processos = Processo::all();
$estatisticas_array = ['total' => 100];
$apoiador_obj = Apoiador::find(1);
```

#### **Nomenclatura de Métodos**
```php
// ✅ Correto
public function getProgressoPercentual(): int
public function addComentario(string $comentario): void
public function podeAvancarFase(): bool

// ❌ Incorreto
public function get_progresso_percentual(): int
public function add_comentario(string $comentario): void
public function pode_avancar_fase(): bool
```

### **Documentação de Código**

#### **DocBlocks Obrigatórios**
```php
/**
 * Avança o processo para a próxima fase
 * 
 * @param string|null $comentario Comentário opcional sobre a mudança
 * @return bool True se avançou com sucesso, false caso contrário
 * @throws \Exception Se não for possível avançar a fase
 */
public function avancarFase(?string $comentario = null): bool
{
    // Implementação...
}
```

#### **Comentários Inline**
```php
// ✅ Correto - Explica o "porquê", não o "o quê"
if ($processo->isUrgente()) {
    // Notificar responsável imediatamente para processos urgentes
    $this->notificarResponsavel($processo);
}
```

---

## 🎨 **Frontend (Blade + CSS)**

### **Convenções Blade**

#### **Nomenclatura de Variáveis**
```php
// ✅ Correto
@foreach($processos as $processo)
    <div class="card">
        <h5>{{ $processo->titulo }}</h5>
    </div>
@endforeach

// ❌ Incorreto
@foreach($processos as $p)
    <div class="card">
        <h5>{{ $p->titulo }}</h5>
    </div>
@endforeach
```

#### **Estrutura de Views**
```php
// ✅ Correto - Sempre use extends e sections
@extends('layouts.app')

@section('title', 'Processos')

@section('content')
<div class="container-fluid">
    <!-- Conteúdo aqui -->
</div>
@endsection
```

### **CSS/SCSS**

#### **Nomenclatura de Classes**
```css
/* ✅ Correto - BEM Methodology */
.processo-card { }
.processo-card__header { }
.processo-card__body { }
.processo-card--urgente { }

/* ❌ Incorreto */
.processoCard { }
.processo_card { }
.processo-card-header { }
```

---

## 🧪 **Testes**

### **Estrutura de Testes**
```
tests/
├── Feature/
│   ├── ProcessoTest.php
│   ├── ApoiadorTest.php
│   └── AuthTest.php
├── Unit/
│   ├── ProcessoTest.php
│   └── Services/
└── Database/
    └── Factories/
```

### **Convenções de Testes**
```php
// ✅ Correto
class ProcessoTest extends TestCase
{
    public function test_pode_criar_processo_com_dados_validos()
    {
        $dados = Processo::factory()->make()->toArray();
        
        $response = $this->post('/processos', $dados);
        
        $response->assertStatus(201);
        $this->assertDatabaseHas('processos', $dados);
    }
    
    public function test_nao_pode_criar_processo_sem_titulo()
    {
        $dados = Processo::factory()->make(['titulo' => ''])->toArray();
        
        $response = $this->post('/processos', $dados);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['titulo']);
    }
}
```

---

## 🔧 **Configuração e Ambiente**

### **Variáveis de Ambiente**
```env
# ✅ Correto - Use nomes descritivos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alert_db
DB_USERNAME=alert_user
DB_PASSWORD=alert_password

# ❌ Incorreto
DB=mysql
HOST=127.0.0.1
PASS=123456
```

### **Configuração de Rotas**
```php
// ✅ Correto - Agrupe rotas relacionadas
Route::middleware(['auth'])->group(function () {
    Route::resource('processos', ProcessoController::class);
    Route::patch('processos/{processo}/status', [ProcessoController::class, 'updateStatus']);
    Route::post('processos/{processo}/comentario', [ProcessoController::class, 'addComentario']);
});
```

---

## 📊 **Banco de Dados**

### **Convenções de Tabelas**
```sql
-- ✅ Correto - Plural, snake_case
CREATE TABLE processos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'em_andamento', 'concluido') DEFAULT 'pendente',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- ❌ Incorreto
CREATE TABLE processo (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Titulo VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'pendente'
);
```

### **Migrations**
```php
// ✅ Correto
Schema::create('processos', function (Blueprint $table) {
    $table->id();
    $table->string('titulo');
    $table->text('descricao')->nullable();
    $table->enum('status', ['pendente', 'em_andamento', 'concluido'])->default('pendente');
    $table->timestamps();
    
    // Índices para performance
    $table->index(['status', 'created_at']);
});
```

---

## 🚀 **Performance e Otimização**

### **Queries Eloquent**
```php
// ✅ Correto - Use eager loading
$processos = Processo::with(['apoiador', 'user'])->get();

// ❌ Incorreto - N+1 problem
$processos = Processo::all();
foreach ($processos as $processo) {
    echo $processo->apoiador->nome; // Query adicional
}
```

### **Cache**
```php
// ✅ Correto - Use cache para dados estáticos
$estatisticas = Cache::remember('estatisticas_processos', 3600, function () {
    return [
        'total' => Processo::count(),
        'urgentes' => Processo::urgentes()->count(),
    ];
});
```

---

## 🔒 **Segurança**

### **Validação**
```php
// ✅ Correto - Use Form Requests
class StoreProcessoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'subtipo' => 'required|in:obra,impedimento,reclamacao,solicitacao,entrega',
            'status' => 'required|in:pendente,em_andamento,concluido,recusado,cancelado',
        ];
    }
}
```

### **Sanitização**
```php
// ✅ Correto - Sanitize inputs
public function store(StoreProcessoRequest $request)
{
    $dados = $request->validated();
    $dados['titulo'] = strip_tags($dados['titulo']);
    
    $processo = Processo::create($dados);
}
```

---

## 📝 **Checklist de Revisão**

### **Antes do Commit**
- [ ] Código segue PSR-12
- [ ] Nomes de variáveis/métodos são descritivos
- [ ] DocBlocks estão presentes em métodos públicos
- [ ] Testes passam
- [ ] Não há código comentado desnecessário
- [ ] Logs de debug foram removidos
- [ ] Validações estão implementadas
- [ ] Tratamento de erros está adequado

### **Antes do Deploy**
- [ ] Todas as migrações foram executadas
- [ ] Cache foi limpo (`php artisan cache:clear`)
- [ ] Configuração foi otimizada (`php artisan config:cache`)
- [ ] Rotas foram otimizadas (`php artisan route:cache`)
- [ ] Views foram otimizadas (`php artisan view:cache`)

---

## 📚 **Recursos Adicionais**

- [PSR-12 Coding Standards](https://www.php-fig.org/psr/psr-12/)
- [Laravel Best Practices](https://laravel.com/docs/best-practices)
- [Laravel Testing](https://laravel.com/docs/testing)
- [Laravel Security](https://laravel.com/docs/security)

---

*Última atualização: Janeiro 2025* 