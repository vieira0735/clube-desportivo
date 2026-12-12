# FC Barcelona · Plantel

Trabalho Prático 01 de Programação Web - Servidor I (CTeSP DWDM, ISLA)

- **Nome:** Leonardo Vieira
- **Número:** a22502193
- **Tema:** Clube desportivo (jogadores N : 1 equipas)

Site público em Laravel com o plantel do FC Barcelona. Mostra os jogadores com filtro por posição, a ficha de cada jogador, as equipas e o plantel de cada equipa.

## Como correr

Requisitos: PHP 8.3 ou superior, Composer e MySQL (por exemplo, o XAMPP). **Liga o MySQL antes de começar.**

1. `composer install`
2. Copia `.env.example` para `.env` (`copy .env.example .env` no Windows, `cp .env.example .env` no Mac/Linux). Se o teu MySQL tiver palavra-passe, escreve-a em `DB_PASSWORD`.
3. `php artisan key:generate`
4. Cria a base de dados `clube_desportivo` (no phpMyAdmin, ou com `CREATE DATABASE clube_desportivo;`).
5. `php artisan migrate:fresh --seed`
6. `php artisan serve` e abre http://localhost:8000

## Páginas

| Endereço | Rota | O que mostra |
|---|---|---|
| `/` | `inicio` | Redireciona para os jogadores |
| `/jogadores?posicao=Defesa` | `jogadores.index` | Listagem com filtro por posição |
| `/jogadores/{id}` | `jogadores.show` | Ficha do jogador |
| `/equipas` | `equipas.index` | Lista de equipas |
| `/equipas/{id}` | `equipas.show` | Uma equipa e o seu plantel |
| qualquer outro | `fallback` | Página 404 |

Um jogador ou uma equipa que não existe também dá 404.

## Base de dados

- `equipas`: nome, escalão e treinador.
- `jogadores`: equipa (chave estrangeira), nome, nacionalidade, posição, número, data de nascimento, altura, pé preferido, jogos, golos, assistências, golos sofridos e biografia.

Cada equipa tem muitos jogadores (`hasMany`) e cada jogador pertence a uma equipa (`belongsTo`). As colunas adicionais estão em migrations separadas, sem editar as primeiras.

## Fontes e créditos

- **Plantel e números:** lista oficial de números do FC Barcelona para 2026/27 (fcbarcelona.com).
- **Estatísticas** (pé preferido, jogos, golos, assistências, golos sofridos): (transfermarket.com), consultadas a (11/12). Onde não encontrei o dado, fica vazio e a página mostra "Sem dados".
- **Fotos dos jogadores:** obtidas em zerozero.com. As imagens pertencem aos respetivos autores e ao site, não têm licença livre e são usadas só para este trabalho académico.