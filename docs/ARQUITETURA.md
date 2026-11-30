# Arquitetura — Destyn Trips

Aplicação web acadêmica **server-rendered** em PHP com MySQL.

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
