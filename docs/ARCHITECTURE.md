# CargoTrace — Architecture & Database Design

## 1. System Architecture

CargoTrace follows a clean **Layered Monolithic Architecture** separating HTTP handling, request validation, business rules, persistence, and external integrations:

```mermaid
flowchart LR
    B[Browser / API Client] --> R[Routes & Middleware\nAuth / Sanctum / CheckRole / CSRF]
    R --> V[Form Requests\nInput Validation & AuthZ]
    V --> C[Web & API Controllers\nHTTP Request/Response]
    C --> S[Service Layer\nShipmentService / TrackingService\nEtaService / ExceptionService\nExternalApiService]
    S --> M[Eloquent Models & Policies\nMySQL 8+ / MariaDB]
    S --> E[External APIs via HTTP Client\nOpenStreetMap Nominatim / RestCountries]
```

## 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "owns (customer_id)"
    USERS ||--o{ SHIPMENTS : "creates (created_by)"
    USERS ||--o{ TRACKING_EVENTS : "records (created_by)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reports / resolves"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "performs"

    CARRIERS ||--o{ SHIPMENTS : "transports"

    LOCATIONS ||--o{ SHIPMENTS : "origin"
    LOCATIONS ||--o{ SHIPMENTS : "destination"
    LOCATIONS ||--o{ SHIPMENTS : "current"
    LOCATIONS ||--o{ TRACKING_EVENTS : "occurs at"
    LOCATIONS ||--o{ SHIPMENT_EXCEPTIONS : "occurs at"

    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "has history"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "experiences"
    SHIPMENTS ||--o{ NOTIFICATIONS : "triggers"

    USERS {
        bigint id PK
        string name
        string email UK
        enum role "admin, operator, customer"
        boolean is_active
        timestamp last_login_at
    }
    CARRIERS {
        bigint id PK
        string name
        string code UK
        enum type "air, sea, land, multimodal"
        boolean is_active
    }
    LOCATIONS {
        bigint id PK
        string name
        string code UK
        enum type "port, airport, warehouse, city"
        string country_code
        decimal latitude
        decimal longitude
    }
    SHIPMENTS {
        bigint id PK
        string tracking_number UK
        string reference_number
        bigint carrier_id FK
        bigint customer_id FK
        bigint origin_location_id FK
        bigint destination_location_id FK
        enum status
        timestamp estimated_arrival
        int eta_delay_days
    }
    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string description
        int quantity
        decimal weight_kg
    }
    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        bigint location_id FK
        enum status
        string description
        timestamp occurred_at
        decimal latitude
        decimal longitude
    }
    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        enum type
        enum severity
        enum status "open, investigating, resolved, closed"
        int delay_days
    }
    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        bigint shipment_id FK
        string title
        timestamp read_at
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string model_type
        bigint model_id
    }
```

## 3. Key Design Decisions
- **Immutable Tracking Events**: `tracking_events` rows are append-only (`hasMany` on `Shipment`). Status transitions always append a new event rather than overwriting prior milestones.
- **Deterministic ETA & Delay Rules**: `EtaService` computes transit time using Haversine distance + transport mode baselines + configurable delay threshold (`CARGOTRACE_DELAY_THRESHOLD_HOURS`), classifying severity (`LOW` 0–6h, `MEDIUM` >6–24h, `HIGH` >24h).
- **Backend-Enforced RBAC**: Both Web and API routes enforce role permissions via `CheckRole` middleware, `ShipmentPolicy`, and `Gate` definitions (`admin`, `adminOrOperator`).
