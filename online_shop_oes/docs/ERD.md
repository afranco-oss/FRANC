# Entity-Relationship Diagram — Online Shop Database

**Student:** Franco, Angel Britney M. | BSICT 2B-2  
**Database:** `OnlineShopDB` (8 tables)

## Table summary

| # | Table | Purpose |
|---|-------|---------|
| 1 | `categories` | Product groupings (Electronics, Clothing, etc.) |
| 2 | `suppliers` | Vendors who supply products |
| 3 | `customers` | Shoppers who place orders |
| 4 | `products` | Items sold in the online shop |
| 5 | `inventory` | Stock quantity and minimum level per product |
| 6 | `orders` | Order header (customer, date, status, total) |
| 7 | `order_items` | Line items (product, qty, price, subtotal) |
| 8 | `payments` | Payment records linked to orders |

## ERD (Mermaid)

```mermaid
erDiagram
    categories ||--o{ products : categorizes
    suppliers ||--o{ products : supplies
    customers ||--o{ orders : places
    products ||--|| inventory : tracked_by
    orders ||--|{ order_items : contains
    products ||--o{ order_items : included_in
    orders ||--o{ payments : paid_via

    categories {
        int category_id PK
        varchar category_name
        text description
    }
    suppliers {
        int supplier_id PK
        varchar supplier_name
        varchar city
        varchar country
    }
    customers {
        int customer_id PK
        varchar first_name
        varchar last_name
        varchar city
        varchar country
    }
    products {
        int product_id PK
        varchar product_name
        decimal price
        int category_id FK
        int supplier_id FK
    }
    inventory {
        int inventory_id PK
        int product_id FK
        int stock_quantity
        int min_stock_level
    }
    orders {
        int order_id PK
        int customer_id FK
        date order_date
        varchar status
        decimal total_amount
    }
    order_items {
        int order_item_id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal unit_price
        decimal subtotal
    }
    payments {
        int payment_id PK
        int order_id FK
        date payment_date
        varchar payment_method
        decimal amount
    }
```

## How the database supports operations

- **Customers** — register and track buyers by city/country (supports marketing and shipping).
- **Products + categories + suppliers** — catalog management and sourcing.
- **Inventory** — low-stock alerts when `stock_quantity <= min_stock_level`.
- **Orders + order_items** — order entry (OES) with line-level detail and revenue reporting.
- **Payments** — reconcile how each order was paid.
