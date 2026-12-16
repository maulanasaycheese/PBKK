# ERD RasaKita

```mermaid
erDiagram
    USERS ||--o{ ORDERS : membuat
    USERS ||--o{ FAVORITES : menyimpan
    USERS ||--o{ REVIEWS : menulis
    KATEGORI ||--o{ PRODUK : mengelompokkan
    PRODUK ||--o{ ORDER_ITEMS : tercatat
    ORDERS ||--|{ ORDER_ITEMS : memiliki
    PRODUK ||--o{ FAVORITES : disimpan
    PRODUK ||--o{ REVIEWS : dinilai

    USERS {
        int id PK
        varchar nama
        varchar username UK
        varchar password
        enum role
    }
    KATEGORI {
        int id PK
        varchar nama
        varchar slug UK
    }
    PRODUK {
        int id PK
        int kategori_id FK
        varchar nama
        varchar slug UK
        int harga
        int stok
        enum level_pedas
    }
    ORDERS {
        int id PK
        varchar invoice UK
        int user_id FK
        int total
        enum status
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int produk_id FK
        int qty
        int subtotal
    }
    FAVORITES {
        int id PK
        int user_id FK
        int produk_id FK
    }
    REVIEWS {
        int id PK
        int user_id FK
        int produk_id FK
        tinyint rating
    }
```
