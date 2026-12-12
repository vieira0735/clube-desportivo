# Clube Desportivo

TP01 de Programação Web - Servidor I · Nome: **(o teu nome)** · Número: **(o teu número)**

Site público de um clube: jogadores (com filtro por posição), equipas e respetivo plantel.

## Como correr

Requisitos: PHP 8.3 ou superior, Composer e MySQL.

1. `composer install`
2. Copiar `.env.example` para `.env` e ajustar o utilizador e a palavra-passe do MySQL
3. `php artisan key:generate`
4. Criar a base de dados: `CREATE DATABASE clube_desportivo;`
5. `php artisan migrate:fresh --seed`
6. `php artisan serve` e abrir http://localhost:8000

## Declaração de uso de IA

Usei o Claude (Anthropic) para gerar o código do projeto: migrations, modelos, seeders, rotas, controllers, views, CSS e este README.
