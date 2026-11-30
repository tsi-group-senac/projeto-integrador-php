# MER — Modelo Entidade-Relacionamento (conceitual)

## Entidades

| Entidade | Descrição | Atributos principais |
| --- | --- | --- |
| **Usuário** | Pessoa autenticável (admin ou cliente) | id, nome, e-mail, senha, papel, datas |
| **Destino** | Local turístico do catálogo | id, nome, descrição, imagem, ativo |
| **Pacote** | Roteiro comercial ligado a um destino | id, título, resumo, descrição, duração, preço, ativo |
| **Compra** | Registro de reserva simulada | id, status, data |

## Relacionamentos

| Relacionamento | Cardinalidade | Descrição |
| --- | --- | --- |
| Destino **possui** Pacote | 1:N | Um destino tem vários pacotes; pacote pertence a um destino |
| Usuário **realiza** Compra | 1:N | Um usuário (cliente) pode ter várias compras |
| Pacote **é reservado em** Compra | 1:N | Um pacote pode aparecer em várias compras |

## Diagrama conceitual

```mermaid
erDiagram
    USUARIO ||--o{ COMPRA : realiza
    PACOTE ||--o{ COMPRA : "é reservado em"
    DESTINO ||--o{ PACOTE : possui

    USUARIO {
        string nome
        string email
        string papel
    }
    DESTINO {
        string nome
        boolean ativo
    }
    PACOTE {
        string titulo
        int duracao_dias
        decimal preco
        boolean ativo
    }
    COMPRA {
        string status
        datetime data
    }
```

## Observações

- Compra não possui valor financeiro cobrado — apenas vínculo histórico.
- Pacote/Destino inativos deixam de aparecer no catálogo, mas preservam histórico.
- Modelo lógico/físico: [`DER.png`](DER.png) e [`DICIONARIO_DE_DADOS.md`](DICIONARIO_DE_DADOS.md).
