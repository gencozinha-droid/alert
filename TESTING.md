# Guia de Testes - ALERT

Este documento fornece informações sobre como executar e escrever testes para o sistema ALERT.

## 🧪 Visão Geral

O ALERT utiliza uma abordagem de testes em camadas para garantir qualidade e confiabilidade:

- **Testes Unitários**: Testam funções e métodos isoladamente
- **Testes de Integração**: Testam interações entre componentes
- **Testes de Feature**: Testam funcionalidades completas
- **Testes de API**: Testam endpoints da API
- **Testes de Browser**: Testam interface do usuário

## 🚀 Executando Testes

### Pré-requisitos

```bash
# Instalar dependências
composer install
npm install

# Configurar ambiente de teste
cp .env.example .env.testing
php artisan key:generate --env=testing
```

### Comandos Básicos

```bash
# Executar todos os testes
make test

# Executar testes específicos
php artisan test --filter=UserTest

# Executar testes com coverage
php artisan test --coverage

# Executar testes em paralelo
php artisan test --parallel

# Executar testes de browser
php artisan dusk

# Executar testes de API
php artisan test --testsuite=api
```

### Comandos Avançados

```bash
# Executar testes com detalhes
php artisan test --verbose

# Executar testes e gerar relatório
php artisan test --coverage-html coverage/

# Executar testes de performance
php artisan test --testsuite=performance

# Executar testes de segurança
php artisan test --testsuite=security

# Executar testes de acessibilidade
php artisan test --testsuite=accessibility
```

## 📝 Escrevendo Testes

### Testes Unitários

```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Services\UserService;

class UserServiceTest extends TestCase
{
    public function test_can_create_user(): void
    {
        $service = new UserService();
        
        $userData = [
            'name' => 'João Silva',
            'email' => 'joao@example.com',
            'password' => 'password123'
        ];
        
        $user = $service->createUser($userData);
        
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('João Silva', $user->name);
        $this->assertEquals('joao@example.com', $user->email);
    }
    
    public function test_cannot_create_user_with_invalid_email(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        
        $service = new UserService();
        
        $userData = [
            'name' => 'João Silva',
            'email' => 'invalid-email',
            'password' => 'password123'
        ];
        
        $service->createUser($userData);
    }
}
```

### Testes de Feature

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Apoiador;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApoiadorTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_user_can_view_apoiadores_list(): void
    {
        $user = User::factory()->create();
        $apoiadores = Apoiador::factory()->count(3)->create();
        
        $response = $this->actingAs($user)
            ->get('/apoiadores');
        
        $response->assertStatus(200);
        $response->assertViewIs('apoiadores.index');
        $response->assertViewHas('apoiadores');
    }
    
    public function test_user_can_create_apoiador(): void
    {
        $user = User::factory()->create();
        
        $apoiadorData = [
            'nome' => 'Maria Santos',
            'email' => 'maria@example.com',
            'telefone' => '(11) 99999-9999',
            'endereco' => 'Rua das Flores, 123',
            'bairro' => 'Centro',
            'cidade' => 'São Paulo',
            'estado' => 'SP'
        ];
        
        $response = $this->actingAs($user)
            ->post('/apoiadores', $apoiadorData);
        
        $response->assertRedirect('/apoiadores');
        $this->assertDatabaseHas('apoiadores', $apoiadorData);
    }
    
    public function test_user_cannot_create_apoiador_with_invalid_data(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)
            ->post('/apoiadores', []);
        
        $response->assertSessionHasErrors(['nome', 'email', 'telefone']);
    }
}
```

### Testes de API

```php
<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use App\Models\Reclamacao;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReclamacaoApiTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_can_get_reclamacoes_list(): void
    {
        $user = User::factory()->create();
        $reclamacoes = Reclamacao::factory()->count(5)->create();
        
        $response = $this->actingAs($user)
            ->getJson('/api/reclamacoes');
        
        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'titulo',
                        'status',
                        'created_at'
                    ]
                ]
            ]);
    }
    
    public function test_can_create_reclamacao(): void
    {
        $user = User::factory()->create();
        $apoiador = Apoiador::factory()->create();
        
        $reclamacaoData = [
            'apoiador_id' => $apoiador->id,
            'titulo' => 'Problema na rua',
            'descricao' => 'Buraco na rua principal',
            'status' => 'Aberto'
        ];
        
        $response = $this->actingAs($user)
            ->postJson('/api/reclamacoes', $reclamacaoData);
        
        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Reclamação criada com sucesso'
            ]);
        
        $this->assertDatabaseHas('reclamacoes', $reclamacaoData);
    }
}
```

### Testes de Browser (Dusk)

```php
<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use App\Models\User;
use Laravel\Dusk\Browser;

class DashboardTest extends DuskTestCase
{
    public function test_user_can_login_and_see_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);
        
        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/')
                ->click('#loginButton')
                ->waitFor('#loginModal')
                ->type('#email', 'test@example.com')
                ->type('#password', 'password')
                ->click('#loginForm button[type="submit"]')
                ->waitForLocation('/dashboard')
                ->assertSee('Dashboard')
                ->assertSee('Total Apoiadores');
        });
    }
    
    public function test_user_can_create_apoiador(): void
    {
        $user = User::factory()->create();
        
        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                ->visit('/apoiadores')
                ->click('#createApoiadorBtn')
                ->waitFor('#createApoiadorModal')
                ->type('#nome', 'João Silva')
                ->type('#email', 'joao@example.com')
                ->type('#telefone', '(11) 99999-9999')
                ->click('#saveApoiadorBtn')
                ->waitForText('Apoiador cadastrado com sucesso')
                ->assertSee('João Silva');
        });
    }
}
```

## 🏭 Factories

### User Factory

```php
<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;
    
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'cargo' => $this->faker->randomElement(['Assessor', 'Coordenador', 'Diretor']),
            'telefone' => $this->faker->phoneNumber(),
            'ativo' => true,
            'remember_token' => Str::random(10),
        ];
    }
    
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'ativo' => false,
        ]);
    }
}
```

### Apoiador Factory

```php
<?php

namespace Database\Factories;

use App\Models\Apoiador;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApoiadorFactory extends Factory
{
    protected $model = Apoiador::class;
    
    public function definition(): array
    {
        return [
            'nome' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'telefone' => $this->faker->phoneNumber(),
            'endereco' => $this->faker->address(),
            'bairro' => $this->faker->city(),
            'cidade' => $this->faker->city(),
            'estado' => $this->faker->stateAbbr(),
            'cep' => $this->faker->postcode(),
            'data_nascimento' => $this->faker->date(),
            'responsavel_id' => User::factory(),
            'observacoes' => $this->faker->paragraph(),
            'ativo' => true,
        ];
    }
}
```

## 🔧 Configuração de Testes

### phpunit.xml

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
>
    <testsuites>
        <testsuite name="Unit">
            <directory suffix="Test.php">./tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory suffix="Test.php">./tests/Feature</directory>
        </testsuite>
        <testsuite name="Api">
            <directory suffix="Test.php">./tests/Feature/Api</directory>
        </testsuite>
        <testsuite name="Browser">
            <directory suffix="Test.php">./tests/Browser</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory suffix=".php">app/</directory>
        </include>
    </source>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="CACHE_DRIVER" value="array"/>
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
        <env name="TELESCOPE_ENABLED" value="false"/>
    </php>
</phpunit>
```

### .env.testing

```env
APP_ENV=testing
APP_DEBUG=true
APP_KEY=base64:your-testing-key-here

DB_CONNECTION=sqlite
DB_DATABASE=:memory:

CACHE_DRIVER=array
SESSION_DRIVER=array
QUEUE_CONNECTION=sync

MAIL_MAILER=array
```

## 📊 Cobertura de Testes

### Configuração do Xdebug

```bash
# Instalar Xdebug
sudo apt install php8.1-xdebug

# Configurar php.ini
sudo nano /etc/php/8.1/cli/php.ini

# Adicionar configurações
[xdebug]
zend_extension=xdebug.so
xdebug.mode=coverage
xdebug.start_with_request=yes
```

### Gerar Relatório de Cobertura

```bash
# Gerar relatório HTML
php artisan test --coverage-html coverage/

# Gerar relatório XML
php artisan test --coverage-xml coverage.xml

# Gerar relatório Clover
php artisan test --coverage-clover coverage.xml
```

### Visualizar Cobertura

```bash
# Abrir relatório no navegador
open coverage/index.html

# Ou usar servidor local
php -S localhost:8000 -t coverage/
```

## 🚨 Testes de Segurança

### Testes de Autenticação

```php
public function test_unauthenticated_user_cannot_access_dashboard(): void
{
    $response = $this->get('/dashboard');
    
    $response->assertRedirect('/login');
}

public function test_user_cannot_access_other_user_data(): void
{
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $apoiador = Apoiador::factory()->create(['responsavel_id' => $user2->id]);
    
    $response = $this->actingAs($user1)
        ->get("/apoiadores/{$apoiador->id}");
    
    $response->assertStatus(403);
}
```

### Testes de Validação

```php
public function test_cannot_create_apoiador_with_invalid_email(): void
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->post('/apoiadores', [
            'nome' => 'Test User',
            'email' => 'invalid-email',
            'telefone' => '(11) 99999-9999'
        ]);
    
    $response->assertSessionHasErrors(['email']);
}

public function test_cannot_upload_invalid_file(): void
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->post('/apoiadores', [
            'nome' => 'Test User',
            'email' => 'test@example.com',
            'telefone' => '(11) 99999-9999',
            'documentos' => [
                UploadedFile::fake()->create('test.exe', 100)
            ]
        ]);
    
    $response->assertSessionHasErrors(['documentos.0']);
}
```

## ⚡ Testes de Performance

### Testes de Performance Básicos

```php
public function test_dashboard_loads_quickly(): void
{
    $user = User::factory()->create();
    
    $startTime = microtime(true);
    
    $response = $this->actingAs($user)
        ->get('/dashboard');
    
    $endTime = microtime(true);
    $loadTime = $endTime - $startTime;
    
    $response->assertStatus(200);
    $this->assertLessThan(2.0, $loadTime, 'Dashboard deve carregar em menos de 2 segundos');
}
```

### Testes de Carga

```php
public function test_can_handle_multiple_concurrent_users(): void
{
    $users = User::factory()->count(10)->create();
    
    $responses = [];
    
    foreach ($users as $user) {
        $responses[] = $this->actingAs($user)
            ->get('/dashboard');
    }
    
    foreach ($responses as $response) {
        $response->assertStatus(200);
    }
}
```

## 🎯 Testes de Acessibilidade

### Testes de Acessibilidade Básicos

```php
public function test_forms_have_proper_labels(): void
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->get('/apoiadores/create');
    
    $response->assertSee('for="nome"');
    $response->assertSee('for="email"');
    $response->assertSee('for="telefone"');
}

public function test_images_have_alt_text(): void
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)
        ->get('/dashboard');
    
    $response->assertSee('alt=');
}
```

## 🔄 CI/CD

### GitHub Actions

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_DATABASE: alert_test
          MYSQL_ROOT_PASSWORD: password
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.1'
        extensions: mbstring, xml, ctype, iconv, intl, pdo_mysql, dom, filter, gd, iconv, json, mbstring, pdo, pdo_mysql, phar, tokenizer, xml, xmlreader, xmlwriter, zip
        coverage: xdebug
    
    - name: Copy .env
      run: php -r "file_exists('.env') || copy('.env.example', '.env');"
    
    - name: Install Dependencies
      run: composer install -q --no-ansi --no-interaction --no-scripts --no-progress --prefer-dist
    
    - name: Generate key
      run: php artisan key:generate
    
    - name: Create Database
      run: |
        mysql -u root -ppassword -e "CREATE DATABASE alert_test;"
    
    - name: Execute tests (Unit and Feature tests) via PHPUnit
      run: vendor/bin/phpunit --coverage-clover coverage.xml
    
    - name: Upload coverage to Codecov
      uses: codecov/codecov-action@v3
      with:
        file: ./coverage.xml
        flags: unittests
        name: codecov-umbrella
        fail_ci_if_error: true
```

## 📈 Métricas de Qualidade

### Configuração do PHPStan

```bash
# Instalar PHPStan
composer require --dev phpstan/phpstan

# Configurar phpstan.neon
parameters:
    level: 8
    paths:
        - app
        - tests
    excludePaths:
        - app/Console/Kernel.php
```

### Configuração do PHP CS Fixer

```bash
# Instalar PHP CS Fixer
composer require --dev friendsofphp/php-cs-fixer

# Configurar .php-cs-fixer.php
<?php

$finder = PhpCsFixer\Finder::create()
    ->in([
        __DIR__ . '/app',
        __DIR__ . '/tests',
    ])
    ->name('*.php')
    ->notName('*.blade.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'ordered_imports' => ['sort_algorithm' => 'alpha'],
        'no_unused_imports' => true,
        'not_operator_with_successor_space' => true,
        'trailing_comma_in_multiline' => true,
        'phpdoc_scalar' => true,
        'unary_operator_spaces' => true,
        'binary_operator_spaces' => true,
        'blank_line_before_statement' => [
            'statements' => ['break', 'continue', 'declare', 'return', 'throw', 'try'],
        ],
        'phpdoc_single_line_var_spacing' => true,
        'phpdoc_var_without_name' => true,
        'method_argument_space' => [
            'on_multiline' => 'ensure_fully_multiline',
            'keep_multiple_spaces_after_comma' => true,
        ],
        'single_trait_insert_per_statement' => true,
    ])
    ->setFinder($finder);
```

## 🎯 Boas Práticas

### Nomenclatura

```php
// ✅ Bom
public function test_user_can_create_apoiador(): void
public function test_cannot_create_apoiador_with_invalid_email(): void
public function test_apoiador_has_required_fields(): void

// ❌ Ruim
public function testCreate(): void
public function test1(): void
public function test_something(): void
```

### Organização

```php
// ✅ Bom - Organizar por funcionalidade
class ApoiadorTest extends TestCase
{
    // Testes de listagem
    public function test_can_view_apoiadores_list(): void
    public function test_can_search_apoiadores(): void
    
    // Testes de criação
    public function test_can_create_apoiador(): void
    public function test_cannot_create_apoiador_with_invalid_data(): void
    
    // Testes de atualização
    public function test_can_update_apoiador(): void
    public function test_cannot_update_apoiador_with_invalid_data(): void
    
    // Testes de exclusão
    public function test_can_delete_apoiador(): void
    public function test_cannot_delete_apoiador_without_permission(): void
}
```

### Assertions

```php
// ✅ Bom - Assertions específicas
$this->assertDatabaseHas('apoiadores', [
    'nome' => 'João Silva',
    'email' => 'joao@example.com'
]);

$this->assertDatabaseMissing('apoiadores', [
    'email' => 'invalid-email'
]);

$response->assertSessionHasErrors(['email', 'telefone']);

// ❌ Ruim - Assertions genéricas
$this->assertTrue(true);
$this->assertNotNull($user);
```

---

**Testes garantem qualidade! 🧪**

*Última atualização: Janeiro 2025* 