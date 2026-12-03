# Boxflow ERP

Base inicial de um sistema de gestão para operações de e-commerce. O Boxflow ERP
pretende centralizar pedidos de compra em duas vias, controle de estoque de
caixas de papelão e cadastro de clientes, com indicadores operacionais e KPIs
para e-commerce planejados para etapas futuras.

## Stack

- Laravel 13 e PHP 8.3+
- Blade para layouts e páginas
- Vue 3 integrado ao Vite
- Tailwind CSS 4
- PostgreSQL

## Requisitos

- PHP 8.3 ou superior e Composer
- Node.js 20.19+ (ou 22.12+) e npm
- PostgreSQL quando funcionalidades que consultam o banco estiverem em uso

## Rodar localmente

Na raiz do projeto, instale e prepare as dependências:

```bash
composer setup
```

O comando instala as dependências PHP e JavaScript, cria o `.env` a partir do
exemplo, gera a chave da aplicação e compila os assets. Ele não executa
migrations.

Em dois terminais, inicie o servidor Laravel e o Vite:

```bash
php artisan serve
```

```bash
npm run dev
```

O `.env.example` já aponta para PostgreSQL em `127.0.0.1:5432` e usa
`boxflow_erp` como banco. A página inicial pode ser desenvolvida sem um banco
em execução; sessões e cache locais usam arquivos e a fila roda de forma
síncrona. Configure o PostgreSQL antes de implementar funcionalidades que
persistem dados.

Quando houver migrations prontas e o banco local estiver configurado, elas
poderão ser executadas explicitamente com:

```bash
php artisan migrate
```

## Qualidade de código

```bash
composer lint       # Verifica o estilo PHP com Pint
composer format     # Formata o PHP com Pint
npm run check       # Executa ESLint e verifica a formatação com Prettier
npm run format      # Formata JavaScript, Vue, CSS e a configuração do Vite
npm run build       # Compila os assets para produção
```

## Status

Boilerplate em organização. A estrutura Blade/Vue, o build de assets e as
verificações de estilo estão preparados; fluxos de negócio, migrations de
domínio, autenticação e indicadores ainda serão implementados.
