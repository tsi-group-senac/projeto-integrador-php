# Documentação técnica — Back-end

## Visão geral

Back-end em **PHP 8 puro** (sem framework), organizado em camadas:

```text
Página PHP → Controller → Service → Model (PDO) → MySQL
```

Ponto único de inicialização: `backend/bootstrap.php` (sessão, i18n, PDO, serviços).

## Estrutura

```text
backend/
├── bootstrap.php
├── config/
│   ├── database.example.php   # modelo versionado
│   └── database.php           # local (gitignore)
├── controllers/
│   ├── AdminController.php
│   ├── PackageController.php
│   └── PurchaseController.php
├── services/
│   ├── AuthService.php
│   ├── CsrfService.php
│   ├── PackageService.php
│   ├── PurchaseService.php
│   └── …
├── models/
│   ├── User.php
│   ├── Destination.php
│   ├── Package.php
│   └── Purchase.php
├── helpers/
├── i18n/
└── data/                      # textos de catálogo / roteiros
```

## Autenticação e autorização

| Mecanismo | Detalhe |
| --- | --- |
| Sessão PHP | Cookie de sessão; regeneração de ID no login |
| Senha | `password_hash` / `password_verify` |
| Papéis | `admin` \| `customer` |
| CSRF | Token por sessão em POSTs mutáveis |
| Guards | `requireAdmin` / `requireCustomer` |

## Controllers

| Controller | Responsabilidade |
| --- | --- |
| `PackageController` | CRUD de pacotes (admin) |
| `PurchaseController` | Simulação de compra (`simulate`) |
| `AdminController` | Métricas e listagens admin |

Auth/register ficam nas páginas + `AuthService`.

## Validação e erros

- Validação de domínio em services (`PackageService::validateInput`, `CardPaymentValidator`)
- Códigos internos alinhados à techspec (`validation_error`, `forbidden`, `not_found`…)
- Falhas de banco: log no servidor + mensagem genérica ao usuário (HTTP 500)

## Segurança

- PDO com `ERRMODE_EXCEPTION` e `EMULATE_PREPARES => false`
- Prepared statements em todos os models
- Escape de saída no front (`e()`)
- Credenciais fora do Git (`database.php`)

## Configuração

1. Copiar `database.example.php` → `database.php`
2. Ajustar host, dbname, user, password
3. Docker Compose injeta variáveis / seed automaticamente

## Testes

```bash
php tests/unit/run.php
php tests/integration/run.php
```

Ver [`../TEST_RESULTS.md`](../TEST_RESULTS.md) e [`.agents/techspec.md`](../../.agents/techspec.md).
