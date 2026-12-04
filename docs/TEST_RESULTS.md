# Resultados de testes — Destyn Trips

**Ambiente:** Docker Compose (`php:8.2-apache` + MySQL 8) · `http://localhost:3080`  
**Data:** 2026-11-30

## Testes de unidade (`php tests/unit/run.php`)

| ID | Caso | Resultado |
| --- | --- | --- |
| TU-01 | Validar cadastro obrigatório | PASS |
| TU-02 | Validar senha e confirmação | PASS |
| TU-03 | Validar pacote ativo | PASS |
| TU-04 | Validar regras do CRUD de pacote | PASS |
| TU-05 | Validar token CSRF | PASS |

## Testes de integração (`php tests/integration/run.php`)

Banco temporário `projeto_integrador_test` criado a partir de `database/database.sql`.

| ID | Caso | Resultado |
| --- | --- | --- |
| TI-01 | Criar e autenticar cliente | PASS |
| TI-02 | Persistir pacote e destino relacionado | PASS |
| TI-03 | Registrar aquisição no usuário da sessão | PASS |
| TI-04 | Bloquear acesso administrativo | PASS |
| TI-05 | Preservar histórico ao desativar pacote | PASS |
| TI-06 | Calcular indicadores administrativos | PASS |
| TI-07 | Cancelar reserva e simular reembolso | PASS |

## Smoke E2E (manual / screenshots)

| Fluxo | Resultado |
| --- | --- |
| Landing HTTP 200 | OK |
| Catálogo / roteiro Dubai | OK |
| Login cliente + dashboard | OK |
| Login admin + pacotes | OK |

Evidências visuais: [`docs/images/`](images/) · checklist: [`tests/e2e/CHECKLIST.md`](../tests/e2e/CHECKLIST.md)
