# Wiki & Base de conhecimento / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Base de conhecimento em Laravel 11 + Tailwind: central de ajuda pública (espaços, página com sumário lateral, busca com trecho) e área editorial com árvore de páginas de dois níveis que reordena e aninha por arrastar, editor de corpo em blocos (parágrafo, subtítulo, lista, citação, código, callout com tom e tabela), histórico de versões com diff por bloco e restauração, moderação de comentários e fila de revisão derivada da data de última revisão. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Árvore de páginas com arrastar e aninhar
- Editor em blocos com callout e tabela
- Histórico com diff por bloco e restaurar
- Fila de revisão por data
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Central: Espaços e mais lidas
- Página: Blocos e sumário lateral
- Editor: Blocos, publicação e histórico
- Revisões: Fila por data

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `editor@compendio.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/wiki-react
- Vue 3: https://github.com/danilo62x/wiki-vue3
- Angular 19: https://github.com/danilo62x/wiki-angular
- HTML estático: https://github.com/danilo62x/wiki-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
