# Arquitetura — Destyn Trips

Aplicação web acadêmica **server-rendered** em PHP com MySQL. Front-end e back-end rodam no **mesmo servidor** (XAMPP/Apache); não há API REST pública.

## Visão em camadas

```text
Navegador
  → frontend/pages + components (HTML, Tailwind CDN, CSS)
  → backend/controllers
  → backend/services (auth, CSRF, domínio)
  → backend/models (PDO prepared statements)
  → MySQL (projeto_integrador)
```

Bootstrap: `backend/bootstrap.php`.

## Diagrama de funcionamento

```mermaid
flowchart TB
  subgraph client["Cliente"]
    B["Navegador<br/>HTML / CSS / JS mínimo"]
  end

  subgraph server["Servidor XAMPP / Apache + PHP"]
    direction TB
    F["frontend/pages + components<br/>Views PHP server-rendered"]
    BOOT["backend/bootstrap.php<br/>sessão · CSRF · PDO · i18n"]
    C["backend/controllers<br/>Package · Purchase · Admin"]
    S["backend/services<br/>Auth · CSRF · Package · Purchase"]
    M["backend/models<br/>User · Destination · Package · Purchase"]
  end

  DB[("MySQL<br/>projeto_integrador")]

  B -->|"GET / POST formulário<br/>(sem API REST)"| F
  F --> BOOT
  BOOT --> C
  C --> S
  S --> M
  M -->|"PDO prepared statements"| DB
  DB --> M
  M --> S
  S --> C
  C -->|"HTML ou redirect PRG"| F
  F -->|"resposta HTML"| B
```

## Fluxo de mutação (POST + CSRF + PRG)

Exemplos: login, compra, exclusão/desativação de pacote.

```mermaid
sequenceDiagram
  participant U as Navegador
  participant P as Página PHP (frontend)
  participant Ctrl as Controller
  participant Svc as Service + CSRF
  participant DB as MySQL

  U->>P: GET formulário
  P-->>U: HTML + csrf_token hidden
  U->>P: POST + csrf_token
  P->>Ctrl: dados do POST
  Ctrl->>Svc: validate CSRF + regra de negócio
  Svc->>DB: INSERT/UPDATE
  DB-->>Svc: OK
  Svc-->>Ctrl: sucesso
  Ctrl-->>U: redirect PRG (nova página)
```

## Princípios

- Sem API REST pública — ações HTTP nas páginas PHP
- Separação clara de papéis `admin` / `customer`
- Mutações via POST + CSRF + PRG
- Catálogo com soft-delete (`is_active`)
- Compra simulada (sem gateway)

## Documentação detalhada

- Front-end: [`entrega/FRONTEND.md`](entrega/FRONTEND.md)
- Back-end: [`entrega/BACKEND.md`](entrega/BACKEND.md)
- Banco: [`entrega/BANCO_DE_DADOS.md`](entrega/BANCO_DE_DADOS.md)
- TechSpec: [`.agents/techspec.md`](../.agents/techspec.md)
