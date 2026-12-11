# Diagrama Entidade-Relacionamento — Carrilho Biblioteca

```mermaid
erDiagram
    LIVRO ||--o{ EMPRESTIMO : "possui"

    LIVRO {
        int id PK
        varchar titulo
        varchar autor
        int quantidade
    }

    EMPRESTIMO {
        int id PK
        int livro_id FK
        varchar nome_leitor
        date data_emprestimo
        date data_devolucao
        varchar status
    }
```
