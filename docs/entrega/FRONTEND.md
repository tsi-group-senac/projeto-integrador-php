# Documentação técnica — Front-end

## Visão geral

O front-end da Destyn Trips é **server-rendered em PHP**: páginas em `frontend/` montam HTML, consomem serviços do `backend/` via `bootstrap.php` e usam **Tailwind CSS (CDN)** + `frontend/css/styles.css` + ícones **Lucide**.

## Estrutura

```text
frontend/
├── index.php                 # Landing
├── components/               # header, footer, logo, cards, messages…
├── pages/
│   ├── about.php, tours.php, package.php, roteiro.php
│   ├── login.php, register.php, logout.php, locale.php
│   ├── client/               # dashboard, purchase
│   └── admin/                # index, packages, package-form, users, reservations
├── css/styles.css
├── js/main.js
└── assets/                   # logos, favicons, images
```

## Responsabilidades

| Área | Arquivos | Função |
| --- | --- | --- |
| Layout | `components/header.php`, `footer.php`, `head.php` | Chrome, i18n, favicons |
| Catálogo | `index.php`, `tours.php`, `roteiro.php` | Destinos e roteiros |
| Auth UI | `login.php`, `register.php` | Formulários + CSRF |
| Cliente | `client/dashboard.php`, `purchase.php` | Histórico e checkout simulado |
| Admin UI | `admin/*.php` | Dashboard e CRUD |

## Stack de UI

- HTML5 semântico
- Tailwind CDN (utilitários) + tokens de marca em CSS (`#faa935`, `#0b2727`)
- Tipografia: Montserrat (UI), Island Moments (detalhes)
- Componentes reutilizáveis sem framework JS SPA
- Interações essenciais funcionam sem JavaScript

## Fluxo de renderização

1. Página inclui `backend/bootstrap.php`
2. Guarda de autenticação (`requireCustomer` / `requireAdmin`) quando necessário
3. Serviços retornam dados; a view escapa com `e()`
4. Componentes parciais montam o layout

## Internacionalização

Arquivos em `backend/i18n/` (`pt_BR`, `en`, `es`). Troca via `locale.php` e sessão.

## Identidade e Figma

- Manual: [`../IDENTIDADE_VISUAL.md`](../IDENTIDADE_VISUAL.md)
- Design Guide: [`DESIGN_GUIDE.pdf`](DESIGN_GUIDE.pdf)
- Figma: https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1

## Breakpoints (mínimo)

360px · 576px · 768px · 992px · 1200px
