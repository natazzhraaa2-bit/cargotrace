# CargoTrace — Architecture & Database Design

## 1. System Architecture

CargoTrace follows a clean **Layered Monolithic Architecture** separating HTTP handling, request validation, business rules, persistence, and external integrations:

```mermaid
flowchart LR
    B["Browser / API Client"] --> R["Routes & Middleware<br/>(Auth, Sanctum, CheckRole, CSRF)"]
    R --> V["Form Requests<br/>(Validation & AuthZ)"]
    V --> C["Web & API Controllers<br/>(HTTP Request/Response)"]
    C --> S["Service Layer<br/>(Shipment, Tracking, ETA, Exception, ExternalApi)"]
    S --> M["Eloquent Models & Policies<br/>(MySQL 8+ / MariaDB)"]
    S --> E["External APIs via HTTP Client<br/>(Nominatim Geocoding / RestCountries)"]
```

---

## 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        enum role "admin | operator | customer"
        string company
        boolean is_active
        timestamp last_login_at
    }

    CARRIERS {
        bigint id PK
        string name
        string code UK
        enum type "air | sea | land | multimodal"
        boolean is_active
    }

    LOCATIONS {
        bigint id PK
        string name
        string code UK
        enum type "port | airport | warehouse | city"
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
        bigint created_by FK
        bigint origin_location_id FK
        bigint destination_location_id FK
        bigint current_location_id FK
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
        bigint created_by FK
        enum status
        string description
        timestamp occurred_at
        decimal latitude
        decimal longitude
    }

    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        bigint location_id FK
        bigint reported_by FK
        bigint resolved_by FK
        enum type
        enum severity "low | medium | high | critical"
        enum status "open | investigating | resolved | closed"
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

    USERS ||--o{ SHIPMENTS : "owns / creates"
    CARRIERS ||--o{ SHIPMENTS : "transports"
    LOCATIONS ||--o{ SHIPMENTS : "origin / dest / current"

    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "has history"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "experiences"
    SHIPMENTS ||--o{ NOTIFICATIONS : "triggers"

    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "performs"
```

---

## 3. Data Dictionary & Cardinality

| Table | Purpose | Key Relationships (Cardinality) |
| :--- | :--- | :--- |
| **`users`** | Stores user accounts and RBAC roles (`admin`, `operator`, `customer`). | `1:N` with `shipments`, `notifications`, `audit_logs`, `tracking_events`, `shipment_exceptions`. |
| **`carriers`** | Stores logistics carriers (`MAER`, `DHLE`, `MSCC`, `FEDX`, etc.). | `1:N` with `shipments` (`carrier_id`). |
| **`locations`** | Stores ports, airports, warehouses, and coordinates (`latitude`, `longitude`). | `1:N` with `shipments` (`origin_location_id`, `destination_location_id`, `current_location_id`), `tracking_events`, `shipment_exceptions`. |
| **`shipments`** | Core shipment entity with lifecycle status, transport mode, ETA, and delay days. | `N:1` to `users`, `carriers`, `locations`; `1:N` to `shipment_items`, `tracking_events`, `shipment_exceptions`, `notifications`. |
| **`shipment_items`** | Stores cargo line items, HS codes, quantity, weight, and handling flags. | `N:1` to `shipments` (`shipment_id`, cascade on delete). |
| **`tracking_events`** | Append-only historical journey milestones (never overwrites old events). | `N:1` to `shipments`, `locations`, `users` (`created_by`). |
| **`shipment_exceptions`** | Tracks operational disruptions (`customs_hold`, `weather`, `delay`, etc.) and resolution. | `N:1` to `shipments`, `locations`, `users` (`reported_by`, `resolved_by`). |
| **`notifications`** | In-app alerts sent to customers on status changes and exceptions. | `N:1` to `users` (`user_id`), `shipments` (`shipment_id`). |
| **`audit_logs`** | Immutable audit trail recording actor, action, affected model, and IP address. | `N:1` to `users` (`user_id`). |

---

## 4. Key Design Decisions
- **Immutable Tracking Events**: `tracking_events` rows are append-only (`hasMany` on `Shipment`). Status transitions always append a new event rather than overwriting prior milestones.
- **Deterministic ETA & Delay Rules**: `EtaService` computes transit time using Haversine distance + transport mode baselines + configurable delay threshold (`CARGOTRACE_DELAY_THRESHOLD_HOURS`), classifying severity (`LOW` 0–6h, `MEDIUM` >6–24h, `HIGH` >24h).
- **Backend-Enforced RBAC**: Both Web and API routes enforce role permissions via `CheckRole` middleware, `ShipmentPolicy`, and `Gate` definitions (`admin`, `adminOrOperator`).
