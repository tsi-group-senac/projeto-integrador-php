# Design Guide e Manual de Identidade Visual — Destyn Trips

**Marca:** Destyn Trips  
**Domínio:** [destyntrips.com.br](https://destyntrips.com.br)  
**Figma (média alta fidelidade):** https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1

---

## 1. Conceito

Destyn Trips comunica viagem com energia e clareza: laranja de marca sobre tipografia sóbria (ink `#0b2727`), com atmosfera de destinos reais (fotografia de viagem) e UI limpa, sem cards excessivos no hero.

## 2. Logo

Arquivos em `frontend/assets/logos/`:

| Arquivo | Uso |
| --- | --- |
| `destyn-trips-logo.png` | Mark (globo + bússola + avião) + wordmark |
| `destyn-trips-mark.png` | Símbolo isolado |
| SVG wrappers | Preferência vetorial quando aplicável |

Chrome do site: `frontend/components/logo.php`.

Favicons gerados a partir do mark (sem texto): `frontend/assets/favicons/`.

## 3. Paleta de cores

| Token | HEX | Uso |
| --- | --- | --- |
| Orange / brand | `#faa935` | CTAs, destaques, ícones, mark |
| Ink | `#0b2727` | Títulos e texto principal |
| Muted | `#6e7074` | Labels e corpo secundário |
| Sky | `#cae5f4` | Faixa de newsletter / apoio |
| White / surfaces | `#ffffff` | Fundos de conteúdo |

## 4. Tipografia

| Papel | Fonte |
| --- | --- |
| UI / títulos | Montserrat |
| Eyebrows / cidades decorativas | Island Moments (script) |

## 5. Componentes visuais

Header, footer, service cards, destination/package cards, experience, gallery, testimonials, subscribe e telas de auth — implementados em `frontend/components/`.

Padrões:

- CTAs em laranja de marca com bom contraste
- Foco visível para teclado
- Imagens com texto alternativo
- Layout responsivo (5+ breakpoints)

## 6. Padrões de interface

- Hierarquia: marca → headline → CTA → conteúdo
- Linguagem de produto (reserva/compra) sem jargão técnico na UI pública
- Estados: vazio, sucesso, erro de validação, loading implícito (server-rendered)
- i18n: `pt_BR` (padrão), `en`, `es`

## 7. Protótipo Figma

O arquivo **Media alta fidelidade** contém as telas de referência da experiência Destyn Trips. A implementação PHP/Tailwind segue tokens e composição definidos nesse arquivo e em [`docs/IDENTIDADE_VISUAL.md`](../IDENTIDADE_VISUAL.md).

**Link:** https://www.figma.com/design/n29z2UkCBbw386nqtGgYhs/Media-alta-fidelidade?node-id=0-1&t=MaV8AsF4yMRRTvNB-1
