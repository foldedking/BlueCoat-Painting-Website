# BlueCoat database relationship diagram

Use this as a guide when drawing the database ERD in draw.io or documenting the schema.

```mermaid
erDiagram
    CUSTOMERS ||--o{ BOOKINGS : submits
    CUSTOMERS ||--o{ MESSAGES : sends
    ADMINS {
        int id PK
        varchar email UK
        varchar password_hash
        timestamp created_at
    }
    CUSTOMERS {
        int id PK
        varchar name
        varchar email UK
        varchar phone
        varchar password_hash
        timestamp created_at
    }
    BOOKINGS {
        int id PK
        int customer_id FK
        varchar reference_code UK
        varchar customer_name
        varchar email
        varchar phone
        varchar address
        varchar service
        varchar project_size
        text description
        date preferred_date
        text photos
        enum status
        decimal quote_amount
        text quote_notes
        timestamp created_at
        timestamp updated_at
    }
    MESSAGES {
        int id PK
        int customer_id FK
        varchar name
        varchar email
        varchar phone
        text message
        timestamp created_at
    }
```

- One customer can submit many booking requests.
- One customer can send many contact messages.
- The `admins` table stores owner login credentials and is not directly related to customer records.
