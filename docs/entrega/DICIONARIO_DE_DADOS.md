# Dicionário de dados — Destyn Trips

Banco: `projeto_integrador` · MySQL 8 · `utf8mb4_unicode_ci`

## users

| Coluna | Tipo | Nulo | Padrão | Descrição |
| --- | --- | --- | --- | --- |
| id | INT UNSIGNED | N | AI PK | Identificador |
| name | VARCHAR(120) | N | — | Nome exibido |
| email | VARCHAR(180) | N | — | Login único |
| password_hash | VARCHAR(255) | N | — | Hash bcrypt/argon |
| role | ENUM('admin','customer') | N | customer | Papel |
| created_at | TIMESTAMP | N | CURRENT_TIMESTAMP | Criação |
| updated_at | TIMESTAMP | N | CURRENT_TIMESTAMP ON UPDATE | Atualização |

**Índices:** PRIMARY (`id`), UNIQUE `uq_users_email` (`email`)

## destinations

| Coluna | Tipo | Nulo | Padrão | Descrição |
| --- | --- | --- | --- | --- |
| id | INT UNSIGNED | N | AI PK | Identificador |
| name | VARCHAR(120) | N | — | Nome do destino |
| description | TEXT | N | — | Texto descritivo |
| image_path | VARCHAR(255) | S | NULL | Caminho da imagem |
| is_active | BOOLEAN | N | TRUE | Visível no catálogo |
| created_at | TIMESTAMP | N | CURRENT_TIMESTAMP | Criação |

**Índices:** PRIMARY (`id`), KEY `idx_destinations_is_active`

## packages

| Coluna | Tipo | Nulo | Padrão | Descrição |
| --- | --- | --- | --- | --- |
| id | INT UNSIGNED | N | AI PK | Identificador |
| destination_id | INT UNSIGNED | N | — | FK → destinations.id |
| title | VARCHAR(160) | N | — | Título comercial |
| summary | VARCHAR(255) | N | — | Resumo para cards |
| description | TEXT | N | — | Roteiro detalhado |
| duration_days | SMALLINT UNSIGNED | N | — | Dias (> 0) |
| price | DECIMAL(10,2) | N | — | Valor ilustrativo (≥ 0) |
| is_active | BOOLEAN | N | TRUE | Disponível |
| created_at | TIMESTAMP | N | CURRENT_TIMESTAMP | Criação |
| updated_at | TIMESTAMP | N | CURRENT_TIMESTAMP ON UPDATE | Atualização |

**Índices:** PRIMARY; KEY destination_id; KEY is_active  
**FK:** `fk_packages_destination` ON DELETE RESTRICT  
**CHECKS:** duration_days > 0; price >= 0

## purchases

| Coluna | Tipo | Nulo | Padrão | Descrição |
| --- | --- | --- | --- | --- |
| id | INT UNSIGNED | N | AI PK | Identificador |
| user_id | INT UNSIGNED | N | — | FK → users.id (cliente) |
| package_id | INT UNSIGNED | N | — | FK → packages.id |
| status | ENUM('confirmed') | N | confirmed | Status da reserva |
| purchased_at | TIMESTAMP | N | CURRENT_TIMESTAMP | Momento do registro |

**Índices:** PRIMARY; KEY user_id; KEY package_id  
**FKs:** `fk_purchases_user`, `fk_purchases_package` ON DELETE RESTRICT
