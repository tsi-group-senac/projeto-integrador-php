# Destyn Trips — README do Projeto Integrador

> Documentação completa do produto Destyn Trips. O `README.md` da raiz permanece o template/instruções do professor (disciplina).

Agência digital de viagens — catálogo de roteiros, autenticação, reservas e área administrativa.

**Stack:** PHP puro · MySQL · Tailwind CSS (CDN) · Lucide · XAMPP / Docker · GitHub  
**Domínio de marca:** [destyntrips.com.br](https://destyntrips.com.br)  
**Figma:** [Média alta fidelidade](https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1)  
**Organização:** [`tsi-group-senac`](https://github.com/tsi-group-senac) · **Repo:** [`projeto-integrador-php`](https://github.com/tsi-group-senac/projeto-integrador-php)

| | |
| --- | --- |
| Setup Windows (faculdade) | [`.agents/SETUP_WINDOWS_XAMPP.md`](.agents/SETUP_WINDOWS_XAMPP.md) |
| PRD / TECH / TASKS | [`AGENTS.md`](AGENTS.md) · [`.agents/`](.agents/) |
| Entrega final | [`docs/entrega/`](docs/entrega/) |
| Backup do banco | [`database/backups/projeto_integrador_backup.sql`](database/backups/projeto_integrador_backup.sql) |

---

## Sobre o projeto

A **Destyn Trips** é a aplicação do Projeto Integrador II: um site acadêmico em que visitantes exploram destinos, clientes se cadastram e reservam pacotes, e administradores gerenciam catálogo, clientes e reservas.

Não há gateway de pagamento real. O checkout valida campos de cartão apenas por **formato e tamanho** e registra a reserva com status `confirmed`.

Desenvolvimento **spec-driven**: PRD → TechSpec → Tasks → implementação ([`AGENTS.md`](AGENTS.md)).

### Objetivos

- Atender aos requisitos da disciplina (login, admin, entidades relacionadas, CRUD, integração FE/BE/DB).
- Oferecer catálogo navegável com identidade visual própria.
- Permitir cadastro, reserva simulada e histórico do cliente.
- Disponibilizar área administrativa com indicadores e CRUD de pacotes.

### Funcionalidades

- Landing page com destinos em destaque, serviços, depoimentos e galeria
- Catálogo de roteiros e página de detalhes dia a dia (`roteiro.php`)
- Cadastro / login com sessão PHP e senhas em `password_hash`
- Área do cliente com histórico de reservas
- Compra com formulário de cartão (validação local) e CSRF
- Admin: dashboard, CRUD de pacotes, clientes e reservas (paginação 10/página)
- i18n: português (`pt_BR`), inglês e espanhol
- Identidade visual Destyn Trips (laranja `#faa935`)

### Requisitos da disciplina atendidos

1. Login com autenticação via banco  
2. Área administrativa protegida  
3. Entidades relacionadas (`users`, `destinations`, `packages`, `purchases`)  
4. CRUD completo de pacotes  
5. Front-end, back-end e banco integrados  
6. Interface navegável com identidade própria  

---

## Demonstração visual

<p align="center">
  <img src="docs/images/home.png" alt="Landing page Destyn Trips" width="800" />
</p>

| Tela | Preview |
| --- | --- |
| Catálogo de roteiros | ![Tours](docs/images/tours.png) |
| Detalhe do roteiro | ![Roteiro](docs/images/roteiro.png) |
| Login | ![Login](docs/images/login.png) |
| Dashboard do cliente | ![Cliente](docs/images/client-dashboard.png) |
| Admin — pacotes | ![Admin](docs/images/admin-packages.png) |

Fluxo de reserva (GIF):

![Fluxo de reserva](docs/images/fluxo-reserva.gif)

> Imagens geradas a partir da aplicação em execução (Docker / localhost:3080).

---

## Stack tecnológica

| Camada | Tecnologia |
| --- | --- |
| Linguagem | PHP 8+ (páginas server-rendered) |
| Banco | MySQL 8 (`utf8mb4`) |
| UI | HTML + Tailwind CDN + CSS próprio |
| Ícones | Lucide (CDN) |
| Segurança | Sessão, CSRF, `password_hash`, escape `e()` |
| Ambiente | XAMPP (faculdade) ou Docker (dev) |

---

## Arquitetura

```text
Navegador
  → frontend/pages/*.php  (+ components/)
  → backend/controllers
  → backend/services
  → backend/models (PDO)
  → MySQL
```

Bootstrap único: `backend/bootstrap.php` (sessão, i18n, PDO, services).

Detalhes: [`docs/entrega/FRONTEND.md`](docs/entrega/FRONTEND.md) · [`docs/entrega/BACKEND.md`](docs/entrega/BACKEND.md) · [`docs/entrega/BANCO_DE_DADOS.md`](docs/entrega/BANCO_DE_DADOS.md)

---

## Modelo de dados

Quatro tabelas com chaves estrangeiras restritivas e desativação lógica (`is_active`) em destinos e pacotes.

```mermaid
erDiagram
    users ||--o{ purchases : "realiza"
    packages ||--o{ purchases : "é reservado em"
    destinations ||--o{ packages : "possui"

    users {
        int id PK
        varchar name
        varchar email UK
        varchar password_hash
        enum role "admin | customer"
        timestamp created_at
        timestamp updated_at
    }

    destinations {
        int id PK
        varchar name
        text description
        varchar image_path
        boolean is_active
        timestamp created_at
    }

    packages {
        int id PK
        int destination_id FK
        varchar title
        varchar summary
        text description
        smallint duration_days
        decimal price
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    purchases {
        int id PK
        int user_id FK
        int package_id FK
        enum status "confirmed"
        timestamp purchased_at
    }
```

**Scripts SQL:** [`database/ddl.sql`](database/ddl.sql) · [`database/dml.sql`](database/dml.sql) · [`database/dql.sql`](database/dql.sql) · dump em [`database/backups/`](database/backups/)

---

## Estrutura do repositório

```text
├── AGENTS.md                # Índice PRD / TECH / TASKS
├── .agents/                 # PRD, techspec, tasks, guia Windows/XAMPP
├── backend/
│   ├── bootstrap.php
│   ├── config/              # database.example.php → database.php (local)
│   ├── controllers/
│   ├── helpers/
│   ├── i18n/
│   ├── models/
│   └── services/
├── database/
│   ├── ddl.sql · dml.sql · dql.sql
│   ├── database.sql         # schema canônico
│   ├── migrations/
│   ├── backups/             # dump completo (estrutura + dados demo)
│   └── seeds/seed.php
├── docs/
│   ├── entrega/             # artefatos da entrega final
│   ├── images/              # screenshots e GIF do README
│   └── …                    # setup, identidade, arquitetura
├── frontend/
│   ├── index.php
│   ├── components/
│   ├── pages/               # públicas, client/, admin/
│   ├── css/ · js/ · assets/
├── tests/
├── docker-compose.yml
└── index.php                # redireciona para frontend/
```

---

## Requisitos de ambiente

- PHP 8.2+ com extensões `pdo_mysql`, `mbstring`, `session`
- MySQL 8 (ou MariaDB compatível)
- Apache (XAMPP) **ou** Docker Compose
- Navegador moderno

---

## Como instalar e configurar

### Opção A — Windows + XAMPP (faculdade)

Passo a passo completo: **[`.agents/SETUP_WINDOWS_XAMPP.md`](.agents/SETUP_WINDOWS_XAMPP.md)**.

1. Inicie **Apache** e **MySQL** no XAMPP.  
2. Coloque o projeto em `C:\xampp\htdocs\projeto-integrador-php\`.  
3. Copie `backend/config/database.example.php` → `backend/config/database.php`.  
4. No phpMyAdmin (`http://localhost/phpmyadmin`), **importe**:

```text
database/backups/projeto_integrador_backup.sql
```

5. Abra:

```text
http://localhost/projeto-integrador-php/
```

### Alternativa (schema + seed)

1. Importe `database/ddl.sql` (ou `database/database.sql`)  
2. Importe `database/dml.sql` **ou** execute `database/seeds/seed.php` com `SEED_ADMIN_PASSWORD` e `SEED_CUSTOMER_PASSWORD`

### Opção B — Docker

```bash
docker compose up -d --build
# app: http://127.0.0.1:3080  ·  MySQL: 127.0.0.1:3307
```

O entrypoint do container espera o MySQL e executa `database/seeds/seed.php` automaticamente (senhas via `SEED_*` no Compose).

---

## Contas de demonstração

Após o seed Docker (ou importar o backup / rodar o seed manualmente):

| Papel | E-mail | Senha |
| --- | --- | --- |
| Admin | `thiago.barbosa@destyntrips.com` | `SenhaAdminDemo1` |
| Admin | `arthur.inacio@destyntrips.com` | `SenhaAdminDemo1` |
| Admin | `pedro.gomes@destyntrips.com` | `SenhaAdminDemo1` |
| Cliente | `marina.costa@destyntrips.com` | `SenhaClienteDemo1` |

Há outros 19 clientes seed com a mesma senha de cliente.

---

## Rotas principais

| Área | URL |
| --- | --- |
| Home | `/frontend/index.php` |
| Sobre | `/frontend/pages/about.php` |
| Roteiros | `/frontend/pages/tours.php` |
| Detalhe (catálogo) | `/frontend/pages/roteiro.php?destino=dubai` |
| Login / Cadastro | `/frontend/pages/login.php` · `register.php` |
| Cliente | `/frontend/pages/client/dashboard.php` |
| Compra | `/frontend/pages/client/purchase.php` |
| Admin | `/frontend/pages/admin/index.php` |
| CRUD pacotes | `/frontend/pages/admin/packages.php` |
| Clientes / Reservas | `/frontend/pages/admin/users.php` · `reservations.php` |

---

## Testes

```bash
php tests/unit/run.php
php tests/integration/run.php   # requer MySQL + database.php
```

Checklist E2E: [`tests/e2e/CHECKLIST.md`](tests/e2e/CHECKLIST.md) · Resultados: [`docs/TEST_RESULTS.md`](docs/TEST_RESULTS.md)

---

## Documentação da entrega final

| Documento | Conteúdo |
| --- | --- |
| [`docs/entrega/ESCOPO_DO_PROJETO.pdf`](docs/entrega/ESCOPO_DO_PROJETO.pdf) | Escopo (problema, objetivos, público, limites) |
| [`docs/entrega/CRONOGRAMA.xlsx`](docs/entrega/CRONOGRAMA.xlsx) | Cronograma e responsáveis |
| [`docs/entrega/REQUISITOS.md`](docs/entrega/REQUISITOS.md) | RF, RNF e regras de negócio |
| [`docs/entrega/DESIGN_GUIDE.pdf`](docs/entrega/DESIGN_GUIDE.pdf) | Design Guide + identidade visual |
| [`AGENTS.md`](AGENTS.md) | PRD, TECH, TASKS |
| [`docs/entrega/FRONTEND.md`](docs/entrega/FRONTEND.md) | Documentação técnica do front-end |
| [`docs/entrega/BACKEND.md`](docs/entrega/BACKEND.md) | Documentação técnica do back-end |
| [`docs/entrega/BANCO_DE_DADOS.md`](docs/entrega/BANCO_DE_DADOS.md) | Documentação do banco |
| [`docs/entrega/DICIONARIO_DE_DADOS.md`](docs/entrega/DICIONARIO_DE_DADOS.md) | Dicionário de dados |
| [`docs/entrega/MER.md`](docs/entrega/MER.md) | Modelo entidade-relacionamento |
| [`docs/entrega/DER.png`](docs/entrega/DER.png) | Diagrama entidade-relacionamento |
| [`docs/IDENTIDADE_VISUAL.md`](docs/IDENTIDADE_VISUAL.md) | Tokens de marca (Markdown) |

---

## Equipe

| Integrante | GitHub |
| --- | --- |
| Thiago José Barbosa | [tjbarbosadev](https://github.com/tjbarbosadev) |
| Arthur Inácio Beltrão | [arthurinacio011](https://github.com/arthurinacio011) |
| Pedro Henrique Gomes da Silva | [pedrogomes3020-sketch](https://github.com/pedrogomes3020-sketch) |

Projeto Integrador II — TSI / Senac · Organização [`tsi-group-senac`](https://github.com/tsi-group-senac)

---

## Licença / uso acadêmico

Material desenvolvido para fins acadêmicos do Projeto Integrador. Não realiza cobranças, reservas ou emissões reais de viagem.
