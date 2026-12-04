# Roteiro de apresentação — Destyn Trips

**Data prevista:** 04/12/2026 (sexta-feira, 19:10–22:45)

**Duração sugerida:** 12–15 minutos + perguntas  
**Integrantes:** Thiago José Barbosa · Arthur Inácio Beltrão · Pedro Henrique Gomes da Silva

---

## Ordem das falas

| # | Bloco | Quem fala | Tempo |
| --- | --- | --- | --- |
| 1 | Problema, objetivos e público | Pedro Henrique Gomes da Silva | 2 min |
| 2 | Design e identidade visual (Figma) | Arthur Inácio Beltrão | 2 min |
| 3 | Arquitetura e tecnologias | Thiago José Barbosa | 2 min |
| 4 | Modelo de dados | Thiago José Barbosa | 1,5 min |
| 5 | Demonstração ao vivo | Todos (piloto: Thiago) | 4 min |
| 6 | Desafios, resultados e evoluções | Arthur + Pedro | 2 min |
| 7 | Encerramento | Equipe | 0,5 min |

Todos devem demonstrar domínio do produto (não só da própria parte).

---

## 1. Problema, objetivos e escopo (Pedro)

- **Problema:** falta de uma aplicação acadêmica completa que una catálogo, auth, reservas e admin.
- **Solução:** Destyn Trips — agência digital simulada.
- **Objetivos:** requisitos da disciplina + identidade própria + documentação spec-driven.
- **Público:** visitante, cliente, administrador.
- **Limites:** sem pagamento real, sem APIs financeiras.

Apoio: `docs/entrega/ESCOPO_DO_PROJETO.pdf`

## 2. Design e identidade (Arthur)

- Marca: laranja `#faa935`, ink `#0b2727`, Montserrat.
- Logo / favicon / componentes.
- Mostrar Figma: https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1
- Relação Figma → implementação PHP/Tailwind.

## 3. Arquitetura e stack (Thiago)

```text
Páginas PHP → Controllers → Services → Models (PDO) → MySQL
```

- PHP 8, MySQL, Tailwind CDN, sessão + CSRF.
- Processo: PRD → TECH → TASKS (`AGENTS.md`).

## 4. Banco de dados (Thiago)

- 4 tabelas: users, destinations, packages, purchases.
- FKs restritivas, soft-delete, checks de preço/duração.
- Mostrar `DER.png` / dicionário.

## 5. Demo ao vivo (checklist)

Ambiente: Docker `http://localhost:3080` **ou** XAMPP.

| Passo | Ação | Conta |
| --- | --- | --- |
| 1 | Landing + catálogo | — |
| 2 | Abrir roteiro (ex.: Dubai) | — |
| 3 | Login cliente | `marina.costa@destyntrips.com` / `SenhaClienteDemo1` |
| 4 | Compra simulada (cartão fictício) | cliente |
| 5 | Dashboard com histórico | cliente |
| 6 | Logout → login admin | `thiago.barbosa@destyntrips.com` / `SenhaAdminDemo1` |
| 7 | Admin: dashboard, pacotes, clientes, reservas | admin |
| 8 | (Opcional) editar/desativar pacote | admin |

**Cartão demo (formato):** número 16 dígitos, validade futura, CVV 3 dígitos, nome qualquer.

## 6. Desafios e evoluções

**Desafios**

- Spec-driven com commits centralizados (autorizado).
- UI fiel ao Figma em PHP sem SPA.
- Compra simulada crível sem gateway.

**Evoluções possíveis**

- Build Tailwind offline, PHPUnit/CI, status de compra além de `confirmed`, deploy público.

## 7. Estudo oral

Material fora do Git (pasta pai): `FAQ_PROFESSOR_DESTYN_TRIPS.md`.

## Contas seed (resumo)

| Papel | E-mail | Senha |
| --- | --- | --- |
| Admin | thiago.barbosa@destyntrips.com | SenhaAdminDemo1 |
| Admin | arthur.inacio@destyntrips.com | SenhaAdminDemo1 |
| Admin | pedro.gomes@destyntrips.com | SenhaAdminDemo1 |
| Cliente | marina.costa@destyntrips.com | SenhaClienteDemo1 |
