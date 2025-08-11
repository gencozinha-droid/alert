# Guia de Deploy - ALERT

Este documento fornece instruções detalhadas para fazer o deploy do sistema ALERT em diferentes ambientes.

## 🚀 Deploy em Produção

### Pré-requisitos

- **Servidor**: Ubuntu 20.04+ ou CentOS 8+
- **PHP**: 8.1+
- **MySQL**: 8.0+ ou PostgreSQL 13+
- **Nginx**: 1.18+ ou Apache 2.4+
- **Redis**: 6.0+ (opcional, para cache)
- **SSL**: Certificado válido
- **Domínio**: Configurado e apontando para o servidor

### Passo a Passo

#### 1. Preparação do Servidor

```bash
# Atualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar dependências
sudo apt install -y nginx mysql-server php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd php8.1-redis composer git unzip

# Configurar MySQL
sudo mysql_secure_installation
```

#### 2. Configurar Nginx

```bash
# Criar configuração do site
sudo nano /etc/nginx/sites-available/alert

# Conteúdo da configuração
server {
    listen 80;
    server_name seu-dominio.com;
    root /var/www/alert/public;
    index index.php;

    # Configurações de segurança
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    # Configurações de performance
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Configurações de upload
    client_max_body_size 40M;

    # Configurações de cache
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}

# Ativar site
sudo ln -s /etc/nginx/sites-available/alert /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### 3. Configurar SSL (Let's Encrypt)

```bash
# Instalar Certbot
sudo apt install certbot python3-certbot-nginx

# Obter certificado
sudo certbot --nginx -d seu-dominio.com

# Configurar renovação automática
sudo crontab -e
# Adicionar: 0 12 * * * /usr/bin/certbot renew --quiet
```

#### 4. Deploy da Aplicação

```bash
# Criar diretório
sudo mkdir -p /var/www/alert
sudo chown -R $USER:$USER /var/www/alert

# Clonar repositório
cd /var/www/alert
git clone https://github.com/seu-usuario/alert.git .

# Instalar dependências
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Configurar permissões
sudo chown -R www-data:www-data /var/www/alert
sudo chmod -R 755 /var/www/alert
sudo chmod -R 775 /var/www/alert/storage
sudo chmod -R 775 /var/www/alert/bootstrap/cache
```

#### 5. Configurar Banco de Dados

```bash
# Criar banco de dados
sudo mysql -u root -p
CREATE DATABASE alert_db;
CREATE USER 'alert_user'@'localhost' IDENTIFIED BY 'sua_senha_forte';
GRANT ALL PRIVILEGES ON alert_db.* TO 'alert_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 6. Configurar Ambiente

```bash
# Copiar arquivo de ambiente
cp .env.example .env

# Editar configurações
nano .env

# Configurações importantes
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seu-dominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alert_db
DB_USERNAME=alert_user
DB_PASSWORD=sua_senha_forte

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Gerar chave da aplicação
php artisan key:generate

# Executar migrations
php artisan migrate --force

# Criar link simbólico do storage
php artisan storage:link

# Otimizar para produção
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 7. Configurar Supervisor (para filas)

```bash
# Instalar Supervisor
sudo apt install supervisor

# Criar configuração
sudo nano /etc/supervisor/conf.d/alert.conf

# Conteúdo
[program:alert-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/alert/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/alert/storage/logs/worker.log
stopwaitsecs=3600

# Recarregar configuração
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start alert-worker:*
```

#### 8. Configurar Cron

```bash
# Editar crontab
crontab -e

# Adicionar tarefas
* * * * * cd /var/www/alert && php artisan schedule:run >> /dev/null 2>&1
0 2 * * * cd /var/www/alert && php artisan backup:run >> /dev/null 2>&1
```

## 🐳 Deploy com Docker

### Docker Compose

```yaml
# docker-compose.prod.yml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: alert_app
    restart: unless-stopped
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
    volumes:
      - ./storage:/var/www/html/storage
      - ./bootstrap/cache:/var/www/html/bootstrap/cache
    networks:
      - alert_network

  webserver:
    image: nginx:alpine
    container_name: alert_nginx
    restart: unless-stopped
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./:/var/www/html
      - ./docker/nginx/prod.conf:/etc/nginx/conf.d/default.conf
      - ./ssl:/etc/nginx/ssl
    networks:
      - alert_network

  db:
    image: mysql:8.0
    container_name: alert_db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: alert_db
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_PASSWORD: alert_password
      MYSQL_USER: alert_user
    volumes:
      - dbdata:/var/lib/mysql
      - ./docker/mysql/my.cnf:/etc/mysql/my.cnf
    networks:
      - alert_network

  redis:
    image: redis:alpine
    container_name: alert_redis
    restart: unless-stopped
    networks:
      - alert_network

networks:
  alert_network:
    driver: bridge

volumes:
  dbdata:
    driver: local
```

### Comandos de Deploy

```bash
# Construir e iniciar
docker-compose -f docker-compose.prod.yml up -d --build

# Executar migrations
docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force

# Otimizar para produção
docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
docker-compose -f docker-compose.prod.yml exec app php artisan route:cache
docker-compose -f docker-compose.prod.yml exec app php artisan view:cache
```

## ☁️ Deploy em Cloud

### AWS

#### EC2 + RDS

```bash
# Criar instância EC2
aws ec2 run-instances \
  --image-id ami-0c02fb55956c7d316 \
  --count 1 \
  --instance-type t3.medium \
  --key-name sua-key \
  --security-group-ids sg-xxxxxxxxx

# Configurar RDS
aws rds create-db-instance \
  --db-instance-identifier alert-db \
  --db-instance-class db.t3.micro \
  --engine mysql \
  --master-username alert_user \
  --master-user-password sua_senha \
  --allocated-storage 20
```

#### ECS + RDS

```yaml
# task-definition.json
{
  "family": "alert",
  "networkMode": "awsvpc",
  "requiresCompatibilities": ["FARGATE"],
  "cpu": "256",
  "memory": "512",
  "executionRoleArn": "arn:aws:iam::account:role/ecsTaskExecutionRole",
  "containerDefinitions": [
    {
      "name": "alert-app",
      "image": "account.dkr.ecr.region.amazonaws.com/alert:latest",
      "portMappings": [
        {
          "containerPort": 80,
          "protocol": "tcp"
        }
      ],
      "environment": [
        {
          "name": "APP_ENV",
          "value": "production"
        }
      ]
    }
  ]
}
```

### Google Cloud

#### Compute Engine

```bash
# Criar instância
gcloud compute instances create alert-server \
  --zone=us-central1-a \
  --machine-type=e2-medium \
  --image-family=ubuntu-2004-lts \
  --image-project=ubuntu-os-cloud

# Configurar firewall
gcloud compute firewall-rules create alert-http \
  --allow tcp:80,tcp:443 \
  --source-ranges 0.0.0.0/0
```

#### Cloud Run

```yaml
# cloudbuild.yaml
steps:
  - name: 'gcr.io/cloud-builders/docker'
    args: ['build', '-t', 'gcr.io/$PROJECT_ID/alert', '.']
  - name: 'gcr.io/cloud-builders/docker'
    args: ['push', 'gcr.io/$PROJECT_ID/alert']
  - name: 'gcr.io/cloud-builders/gcloud'
    args:
      - 'run'
      - 'deploy'
      - 'alert'
      - '--image'
      - 'gcr.io/$PROJECT_ID/alert'
      - '--region'
      - 'us-central1'
      - '--platform'
      - 'managed'
```

### Azure

#### App Service

```bash
# Criar App Service
az appservice plan create \
  --name alert-plan \
  --resource-group alert-rg \
  --sku B1

az webapp create \
  --name alert-app \
  --resource-group alert-rg \
  --plan alert-plan \
  --runtime "PHP|8.1"

# Configurar variáveis de ambiente
az webapp config appsettings set \
  --name alert-app \
  --resource-group alert-rg \
  --settings APP_ENV=production
```

## 🔧 Configurações de Ambiente

### Variáveis de Ambiente

```env
# Produção
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seu-dominio.com

# Banco de dados
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alert_db
DB_USERNAME=alert_user
DB_PASSWORD=sua_senha_forte

# Cache
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# APIs
OPENAI_API_KEY=sua_chave
WEATHER_API_KEY=sua_chave
WHATSAPP_API_KEY=sua_chave

# Logs
LOG_CHANNEL=stack
LOG_LEVEL=error

# Segurança
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=strict
```

### Configurações de Performance

```php
// config/cache.php
'default' => env('CACHE_DRIVER', 'redis'),

'stores' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'cache',
    ],
],

// config/session.php
'driver' => env('SESSION_DRIVER', 'redis'),
'secure' => env('SESSION_SECURE_COOKIE', true),
'same_site' => env('SESSION_SAME_SITE', 'strict'),
```

## 📊 Monitoramento

### Logs

```bash
# Logs da aplicação
tail -f /var/www/alert/storage/logs/laravel.log

# Logs do Nginx
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log

# Logs do MySQL
tail -f /var/log/mysql/error.log

# Logs do Supervisor
tail -f /var/log/supervisor/alert-worker.log
```

### Métricas

```bash
# Status dos serviços
sudo systemctl status nginx
sudo systemctl status php8.1-fpm
sudo systemctl status mysql
sudo systemctl status redis

# Uso de recursos
htop
df -h
free -h
```

### Backup

```bash
# Backup do banco
mysqldump -u alert_user -p alert_db > backup_$(date +%Y%m%d_%H%M%S).sql

# Backup dos arquivos
tar -czf alert_backup_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/alert

# Script automatizado
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u alert_user -p alert_db > /backups/db_$DATE.sql
tar -czf /backups/files_$DATE.tar.gz /var/www/alert
find /backups -name "*.sql" -mtime +7 -delete
find /backups -name "*.tar.gz" -mtime +7 -delete
```

## 🔒 Segurança

### Firewall

```bash
# Configurar UFW
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

### SSL/TLS

```bash
# Configurar SSL
sudo certbot --nginx -d seu-dominio.com

# Configurar HSTS
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
```

### Headers de Segurança

```nginx
# Nginx
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header X-XSS-Protection "1; mode=block" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline';" always;
```

## 🚨 Troubleshooting

### Problemas Comuns

#### Erro 500
```bash
# Verificar logs
tail -f /var/www/alert/storage/logs/laravel.log

# Verificar permissões
sudo chown -R www-data:www-data /var/www/alert
sudo chmod -R 755 /var/www/alert
sudo chmod -R 775 /var/www/alert/storage
```

#### Erro de Conexão com Banco
```bash
# Testar conexão
mysql -u alert_user -p -h 127.0.0.1 alert_db

# Verificar configurações
php artisan tinker
DB::connection()->getPdo();
```

#### Performance Lenta
```bash
# Verificar cache
php artisan cache:clear
php artisan config:cache
php artisan route:cache

# Verificar filas
php artisan queue:work --verbose

# Verificar logs de performance
tail -f /var/log/nginx/access.log | grep -E "(500|404|slow)"
```

### Comandos Úteis

```bash
# Verificar status
php artisan about

# Verificar rotas
php artisan route:list

# Verificar cache
php artisan cache:table

# Verificar filas
php artisan queue:table

# Verificar storage
php artisan storage:link

# Verificar permissões
ls -la /var/www/alert/storage
ls -la /var/www/alert/bootstrap/cache
```

---

**Deploy seguro e eficiente! 🚀**

*Última atualização: Janeiro 2024* 