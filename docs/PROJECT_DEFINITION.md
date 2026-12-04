# Definição do Projeto

Documento de identidade do grupo e da proposta Destyn Trips (Atividade 01 / entrega final).

## Equipe

**Nome da equipe:** Destyn Trips / tsi-group-senac

**Integrantes:**

| Nome | GitHub | Responsabilidade |
| --- | --- | --- |
| Thiago José Barbosa | [tjbarbosadev](https://github.com/tjbarbosadev) | Spec-driven lead, backend, banco, integração, commits |
| Arthur Inácio Beltrão | [arthurinacio011](https://github.com/arthurinacio011) | Design / Figma, identidade visual, revisão de UI |
| Pedro Henrique Gomes da Silva | [pedrogomes3020-sketch](https://github.com/pedrogomes3020-sketch) | Requisitos, documentação, apresentação |

> Processo: PRD → TechSpec → Tasks → código. Commits centralizados em `tjbarbosadev` por acordo pedagógico (spec-driven).

## Aplicação

**Nome:** Destyn Trips

**Segmento:** Agência digital de viagens (simulação acadêmica)

**Problema:** Visitantes e clientes precisam descobrir roteiros, cadastrar-se e registrar reservas de pacotes em uma aplicação web completa (front, back e banco), sem pagamento real.

**Público-alvo:** Visitantes curiosos por destinos; clientes cadastrados que reservam pacotes; administradores que gerenciam catálogo e acompanham indicadores.

**Objetivo:** Entregar uma aplicação web dinâmica que atenda aos requisitos da disciplina (login, admin, entidades relacionadas, CRUD, integração FE/BE/DB e identidade visual própria).

## Funcionalidades iniciais

- Landing page e catálogo de roteiros
- Cadastro / login com sessão
- Compra simulada e histórico do cliente
- Área administrativa (dashboard, CRUD de pacotes, clientes e reservas)

## Entidades iniciais do banco

1. `users`
2. `destinations`
3. `packages`
4. `purchases`

**Relacionamento esperado:**

```text
users (1) -------- (N) purchases (N) -------- (1) packages (N) -------- (1) destinations
```

## Links

- Figma: https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1
- Board: Notion da disciplina (Projeto Integrador II)
- Organization: https://github.com/tsi-group-senac
- Repositório: https://github.com/tsi-group-senac/projeto-integrador-php
- Domínio de marca: https://destyntrips.com.br
