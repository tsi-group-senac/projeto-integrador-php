# Documentação técnica — Banco de Dados

## Visão geral

Banco **MySQL 8**, schema `projeto_integrador`, charset `utf8mb4` / `utf8mb4_unicode_ci`, engine **InnoDB**.

## Artefatos SQL

| Arquivo | Tipo | Descrição |
| --- | --- | --- |
| [`database/ddl.sql`](../../database/ddl.sql) | DDL | Criação do banco e tabelas |
| [`database/dml.sql`](../../database/dml.sql) | DML | Dados demonstrativos (INSERT) |
| [`database/dql.sql`](../../database/dql.sql) | DQL | Consultas de exemplo |
| [`database/migrations/001_initial_schema.sql`](../../database/migrations/001_initial_schema.sql) | Migration | Schema inicial versionado |
| [`database/backups/projeto_integrador_backup.sql`](../../database/backups/projeto_integrador_backup.sql) | Dump | Backup completo (estrutura + dados) |
| [`database/database.sql`](../../database/database.sql) | Schema canônico | Mesmo conteúdo do DDL |

## Modelo lógico

```text
users (1) ──< purchases >── (1) packages >── (1) destinations
```

- `users.email` UNIQUE  
- FKs com `ON UPDATE CASCADE` e `ON DELETE RESTRICT`  
- Soft-delete de catálogo via `is_active`

## Tabelas

| Tabela | Papel |
| --- | --- |
| `users` | Contas `admin` / `customer` |
| `destinations` | Destinos do catálogo |
| `packages` | Roteiros/pacotes (CRUD principal) |
| `purchases` | Reservas simuladas (`confirmed`) |

Detalhamento campo a campo: [`DICIONARIO_DE_DADOS.md`](DICIONARIO_DE_DADOS.md)  
MER: [`MER.md`](MER.md) · DER: [`DER.png`](DER.png)

## Constraints relevantes

- `chk_packages_duration_days`: `duration_days > 0`
- `chk_packages_price`: `price >= 0`
- Índices em `is_active`, FKs de `packages` e `purchases`

## Como popular

**Recomendado (demo completa):** importar o dump em `database/backups/`.

**Alternativa:** DDL + `dml.sql` ou `php database/seeds/seed.php` com variáveis `SEED_*`.

## Acesso pela aplicação

PDO configurado em `backend/config/database.php`, inicializado em `bootstrap.php`. Models encapsulam SQL parametrizado.
