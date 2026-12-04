# Escopo do projeto — Destyn Trips

**Disciplina:** Projeto Integrador II — Aplicação Web Dinâmica  
**Equipe:** Thiago José Barbosa, Arthur Inácio Beltrão, Pedro Henrique Gomes da Silva  
**Organização:** [tsi-group-senac](https://github.com/tsi-group-senac)  
**Repositório:** [projeto-integrador-php](https://github.com/tsi-group-senac/projeto-integrador-php)  
**Figma:** [Média alta fidelidade](https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1)

---

## 1. Problema

Estudantes e visitantes precisam de uma aplicação web completa que demonstre, de ponta a ponta, o funcionamento de uma agência digital de viagens: descoberta de destinos, autenticação, registro de reservas e gestão administrativa — com front-end, back-end e banco de dados integrados.

No mercado real, esse tipo de solução envolve pagamentos e integrações complexas. No contexto acadêmico, o desafio é entregar o **núcleo funcional** (catálogo, sessão, papéis, CRUD e persistência) com qualidade de código, documentação e identidade visual próprias, sem depender de gateways financeiros.

## 2. Objetivos

### Objetivo geral

Desenvolver a aplicação **Destyn Trips**, um site acadêmico de agência de viagens que consolida os requisitos do Projeto Integrador II.

### Objetivos específicos

- Apresentar landing page e catálogo de roteiros com identidade Destyn Trips.
- Permitir cadastro e login de clientes com sessão segura.
- Registrar reservas simuladas e exibir histórico no dashboard do cliente.
- Oferecer área administrativa protegida com indicadores e CRUD de pacotes.
- Documentar o produto (PRD, TECH, TASKS, SQL, design e manuais técnicos).
- Seguir processo **spec-driven** (especificação antes da implementação).

## 3. Justificativa

A disciplina exige evidência de domínio em aplicação web dinâmica: modelagem relacional, autenticação, autorização, organização de código e colaboração via GitHub. Destyn Trips materializa esses requisitos em um domínio compreensível (turismo), com marca própria ([destyntrips.com.br](https://destyntrips.com.br)), protótipo no Figma e artefatos reutilizáveis como portfólio.

## 4. Público-alvo

| Persona | Necessidade |
| --- | --- |
| **Visitante** | Explorar destinos e roteiros sem conta. |
| **Cliente** | Cadastrar-se, reservar pacote e consultar histórico. |
| **Administrador** | Gerenciar pacotes e acompanhar clientes/reservas. |
| **Avaliador acadêmico** | Verificar requisitos, documentação e demonstração. |

## 5. Limites da solução (escopo)

### Incluído

- PHP server-rendered + MySQL + Tailwind CDN
- Quatro entidades relacionadas (`users`, `destinations`, `packages`, `purchases`)
- Autenticação por sessão, CSRF, papéis `admin` / `customer`
- CRUD completo de pacotes (desativação lógica)
- Compra simulada com validação de cartão por formato
- i18n (`pt_BR`, `en`, `es`)
- Ambiente XAMPP e Docker

### Excluído

- Pagamento real ou gateway financeiro
- Reserva/emissão real de passagens ou hotéis
- APIs externas de mapas, clima ou companhias
- Aplicativo nativo
- Recursos avançados (cupons, fidelidade, chat, estoque dinâmico)

## 6. Critérios de sucesso

- Aplicação executável em XAMPP/Docker com dados demo
- Requisitos funcionais RF1–RF30 atendidos no escopo acadêmico
- Repositório público com documentação da entrega final
- Demonstração oral com participação dos três integrantes
