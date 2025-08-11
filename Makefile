# ALERT - Sistema de Gestão Política
# Makefile para comandos comuns

.PHONY: help install setup dev build test clean docker-up docker-down

# Cores para output
RED=\033[0;31m
GREEN=\033[0;32m
YELLOW=\033[1;33m
BLUE=\033[0;34m
NC=\033[0m # No Color

help: ## Mostra esta ajuda
	@echo "$(BLUE)ALERT - Sistema de Gestão Política$(NC)"
	@echo "$(YELLOW)Comandos disponíveis:$(NC)"
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  $(GREEN)%-15s$(NC) %s\n", $$1, $$2}'

install: ## Instala todas as dependências
	@echo "$(BLUE)Instalando dependências PHP...$(NC)"
	composer install
	@echo "$(BLUE)Instalando dependências Node.js...$(NC)"
	npm install
	@echo "$(GREEN)✓ Dependências instaladas com sucesso!$(NC)"

setup: ## Configura o projeto pela primeira vez
	@echo "$(BLUE)Configurando o projeto ALERT...$(NC)"
	@if [ ! -f .env ]; then \
		echo "$(YELLOW)Criando arquivo .env...$(NC)"; \
		cp .env.example .env; \
	fi
	@echo "$(BLUE)Gerando chave da aplicação...$(NC)"
	php artisan key:generate
	@echo "$(BLUE)Executando migrations...$(NC)"
	php artisan migrate
	@echo "$(BLUE)Criando link simbólico do storage...$(NC)"
	php artisan storage:link
	@echo "$(BLUE)Compilando assets...$(NC)"
	npm run build
	@echo "$(GREEN)✓ Projeto configurado com sucesso!$(NC)"
	@echo "$(YELLOW)Lembre-se de configurar o banco de dados no arquivo .env$(NC)"

dev: ## Inicia o servidor de desenvolvimento
	@echo "$(BLUE)Iniciando servidor de desenvolvimento...$(NC)"
	php artisan serve

build: ## Compila os assets para produção
	@echo "$(BLUE)Compilando assets...$(NC)"
	npm run build
	@echo "$(GREEN)✓ Assets compilados com sucesso!$(NC)"

test: ## Executa os testes
	@echo "$(BLUE)Executando testes...$(NC)"
	php artisan test

clean: ## Limpa caches e arquivos temporários
	@echo "$(BLUE)Limpando caches...$(NC)"
	php artisan cache:clear
	php artisan config:clear
	php artisan view:clear
	php artisan route:clear
	@echo "$(GREEN)✓ Caches limpos com sucesso!$(NC)"

docker-up: ## Inicia os containers Docker
	@echo "$(BLUE)Iniciando containers Docker...$(NC)"
	docker-compose up -d
	@echo "$(GREEN)✓ Containers iniciados!$(NC)"
	@echo "$(YELLOW)Acesse: http://localhost:8000$(NC)"

docker-down: ## Para os containers Docker
	@echo "$(BLUE)Parando containers Docker...$(NC)"
	docker-compose down
	@echo "$(GREEN)✓ Containers parados!$(NC)"

docker-build: ## Constrói as imagens Docker
	@echo "$(BLUE)Construindo imagens Docker...$(NC)"
	docker-compose build
	@echo "$(GREEN)✓ Imagens construídas!$(NC)"

fresh: ## Reseta o banco de dados e executa migrations
	@echo "$(BLUE)Resetando banco de dados...$(NC)"
	php artisan migrate:fresh --seed
	@echo "$(GREEN)✓ Banco resetado com sucesso!$(NC)"

seed: ## Executa os seeders
	@echo "$(BLUE)Executando seeders...$(NC)"
	php artisan db:seed
	@echo "$(GREEN)✓ Seeders executados!$(NC)"

optimize: ## Otimiza o Laravel para produção
	@echo "$(BLUE)Otimizando Laravel...$(NC)"
	php artisan config:cache
	php artisan route:cache
	php artisan view:cache
	@echo "$(GREEN)✓ Laravel otimizado!$(NC)"

logs: ## Mostra os logs da aplicação
	@echo "$(BLUE)Mostrando logs...$(NC)"
	tail -f storage/logs/laravel.log

status: ## Mostra o status do projeto
	@echo "$(BLUE)Status do projeto ALERT:$(NC)"
	@echo "$(YELLOW)PHP Version:$(NC) $(shell php -v | head -n1)"
	@echo "$(YELLOW)Composer:$(NC) $(shell composer --version | head -n1)"
	@echo "$(YELLOW)Node.js:$(NC) $(shell node --version)"
	@echo "$(YELLOW)NPM:$(NC) $(shell npm --version)"
	@echo "$(YELLOW)Laravel:$(NC) $(shell php artisan --version)" 