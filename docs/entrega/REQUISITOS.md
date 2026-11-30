# Requisitos e regras de negócio — Destyn Trips

Fonte: [`.agents/prd.md`](../../.agents/prd.md) e [`.agents/techspec.md`](../../.agents/techspec.md).

## 1. Requisitos funcionais (RF)

### Landing page e catálogo

| ID | Requisito |
| --- | --- |
| RF1 | Apresentar landing page com identidade e proposta da agência. |
| RF2 | Listar roteiros com destino, título, resumo e dados principais. |
| RF3 | Permitir abrir detalhes de um roteiro selecionado. |
| RF4 | Indicar ações disponíveis (detalhes, cadastro, aquisição). |

### Cadastro e acesso

| ID | Requisito |
| --- | --- |
| RF5 | Formulário de cadastro de cliente com dados necessários. |
| RF6 | Validar campos obrigatórios e informar erros compreensíveis. |
| RF7 | Permitir acesso à área restrita com credenciais válidas. |
| RF8 | Impedir acesso não autenticado às funções de cliente. |
| RF9 | Permitir encerrar a sessão. |

### Compra simulada e histórico

| ID | Requisito |
| --- | --- |
| RF10 | Cliente válido pode iniciar aquisição de um roteiro. |
| RF11 | Apresentar resumo do roteiro antes da confirmação. |
| RF12 | Deixar explícito que não há pagamento/reserva real (escopo acadêmico). |
| RF13 | Ao confirmar, associar o roteiro ao perfil do cliente. |
| RF14 | Informar visualmente o resultado da operação. |
| RF15 | Listar no dashboard do cliente todos os roteiros associados. |

### Dashboard do cliente

| ID | Requisito |
| --- | --- |
| RF16 | Exibir resumo do perfil autenticado. |
| RF17 | Exibir quantidade e lista de roteiros adquiridos. |
| RF18 | Estado vazio orientativo quando não houver viagens. |
| RF19 | Navegação clara entre perfil, histórico e logout. |

### Área administrativa

| ID | Requisito |
| --- | --- |
| RF20 | Área administrativa protegida por autenticação e autorização. |
| RF21 | Consultar lista de clientes cadastrados. |
| RF22 | Consultar informações resumidas de clientes e roteiros. |
| RF23 | Exibir total de clientes e total de pacotes adquiridos. |
| RF24 | Separar permissões de administrador e cliente. |
| RF25 | CRUD completo de pacotes (criar, listar, editar, desativar). |

### Acessibilidade e responsividade

| ID | Requisito |
| --- | --- |
| RF26 | Navegação por teclado nas jornadas principais. |
| RF27 | Rótulos e estados compreensíveis em formulários. |
| RF28 | Contraste, foco visível, semântica e alternativas textuais. |
| RF29 | Adaptar layout a pelo menos cinco breakpoints. |
| RF30 | Preservar informações e ações essenciais em telas pequenas. |

---

## 2. Requisitos não funcionais (RNF)

| ID | Categoria | Requisito |
| --- | --- | --- |
| RNF1 | Segurança | Senhas com `password_hash` / `password_verify`; nunca expor hash. |
| RNF2 | Segurança | Tokens CSRF em operações POST que alteram estado. |
| RNF3 | Segurança | Escape de saída com `htmlspecialchars` / helper `e()`. |
| RNF4 | Segurança | Consultas via PDO prepared statements. |
| RNF5 | Segurança | Regeneração de ID de sessão após login. |
| RNF6 | Desempenho | Paginação administrativa (10 itens por página). |
| RNF7 | Usabilidade | Mensagens genéricas em falhas internas (sem SQL/stack). |
| RNF8 | Compatibilidade | PHP 8+, MySQL 8, Apache (XAMPP) ou Docker. |
| RNF9 | Internacionalização | Interface em `pt_BR`, `en` e `es`. |
| RNF10 | Manutenibilidade | Separação páginas → controllers → services → models. |
| RNF11 | Disponibilidade | Ambiente acadêmico local; sem SLA de produção. |
| RNF12 | Privacidade | Dados de demonstração; sem dados pessoais reais de terceiros. |

---

## 3. Regras de negócio (RN)

| ID | Regra |
| --- | --- |
| RN1 | Cadastro público cria apenas usuários com papel `customer`. |
| RN2 | Administradores não são criados pelo formulário público. |
| RN3 | Somente pacotes com `is_active = 1` aparecem no catálogo e podem ser adquiridos. |
| RN4 | A aquisição usa o `user_id` da sessão — nunca um ID enviado pelo cliente. |
| RN5 | Status da compra é sempre `confirmed` (sem gateway financeiro). |
| RN6 | Validação de cartão é apenas de formato/tamanho (simulação). |
| RN7 | Exclusão de pacote com histórico é lógica (`is_active = 0`), não física. |
| RN8 | FKs com `ON DELETE RESTRICT` impedem apagar destino/pacote referenciado. |
| RN9 | `duration_days > 0` e `price >= 0` (constraints no banco). |
| RN10 | E-mail de usuário é único (`UNIQUE`). |
| RN11 | Cliente não acessa rotas `/admin/*`; admin não usa área de compra de cliente. |
| RN12 | Múltiplas compras do mesmo pacote pelo mesmo cliente são permitidas (sem estoque). |
| RN13 | Preço exibido é ilustrativo e não inicia cobrança. |
| RN14 | Destinos inativos não devem alimentar novos pacotes ativos no catálogo público. |

---

## 4. Fora do escopo

- Gateways de pagamento e APIs financeiras
- Reserva/emissão real de passagens ou hospedagens
- APIs externas de mapas, clima ou companhias aéreas
- App nativo mobile
- Fidelidade, cupons, avaliações e atendimento completo
