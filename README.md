# CargoTrace — Global Shipment Visibility & Tracking Platform

CargoTrace is a full-stack logistics visibility and shipment tracking platform built with **Laravel**, **MySQL**, **Blade**, **Tailwind CSS**, **Laravel Sanctum**, **Leaflet.js + OpenStreetMap**, and **Chart.js**.

---

## Problem Statement

Logistics operations and customers often face fragmented shipment visibility:
- Tracking updates are scattered across carriers with no unified historical timeline.
- Delays and exceptions (customs holds, port congestion, weather) are not detected deterministically or surfaced centrally.
- Customers lack self-service route visibility, while operators need an actionable dashboard to prioritize exceptions.

CargoTrace solves this by centralizing shipment lifecycle management, immutable tracking timelines, deterministic ETA/delay evaluation, interactive route maps, exception workflows, and role-based REST APIs.

---

## Key Features

- **Role-Based Access Control (RBAC)**:
  - **Administrator**: Manage users, carriers, locations, shipments, and view system audit logs.
  - **Logistics Operator**: Create/update shipments, transition statuses, append tracking events, and manage exceptions.
  - **Customer**: View only their own shipments, timelines, route maps, exceptions, and in-app notifications.
- **Strict Shipment Lifecycle**: Backend-validated status state machine (`draft → pending → picked_up → in_transit → at_customs → out_for_delivery → delivered`, plus `on_hold`, `failed_delivery`, `returned`, `cancelled`). Terminal statuses cannot revert.
- **Immutable Historical Tracking Timeline**: Every update appends a new `tracking_events` record with timestamp, location, coordinates, and actor.
- **Deterministic & Configurable ETA/Delay Engine (`EtaService`)**: Configurable `CARGOTRACE_DELAY_THRESHOLD_HOURS` in `.env` with deterministic severity rules (`LOW` 0–6h, `MEDIUM` >6–24h, `HIGH` >24h).
- **Exception Management (`ExceptionService`)**: Track `customs_hold`, `weather`, `delay`, `damage`, `lost`, `documentation`, etc. High/critical exceptions automatically place shipments `on_hold` and notify customers.
- **Interactive Maps (Leaflet.js + OpenStreetMap)**: Origin, waypoint, current location, and destination markers with popups and route polylines.
- **External API Integration (`ExternalApiService`)**: Geocoding via OpenStreetMap Nominatim and country metadata via RestCountries using Laravel HTTP Client with timeout & error handling.
- **Live Analytics Dashboard (Chart.js)**: Real-time KPIs, delay rate, open exceptions, and status/carrier charts queried directly from MySQL.
- **REST API (Laravel Sanctum)**: Token-authenticated JSON endpoints with Form Request validation, pagination, filtering, and consistent HTTP status codes (`200`, `201`, `401`, `403`, `404`, `422`).
- **In-App Notifications & Audit Logs**: Automated customer notifications and actor/action/model audit trails.

---

## Tech Stack

- **Backend**: PHP 8.0+, Laravel 9, Laravel Sanctum, Eloquent ORM
- **Database**: MySQL 8+ / MariaDB 10.4+
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js, Chart.js, Leaflet.js + OpenStreetMap
- **Testing**: PHPUnit (Feature & Unit tests)
- **API Docs**: Postman Collection v2.1 (`docs/postman_collection.json`)

---

## Architecture & Database Design

See [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) for the **Mermaid System Architecture Diagram**, **Entity Relationship Diagram (ERD)** covering all 9 required tables (`users`, `carriers`, `locations`, `shipments`, `shipment_items`, `tracking_events`, `shipment_exceptions`, `notifications`, `audit_logs`), and design decisions.

---

## Local Setup Instructions

1. **Clone & Install Dependencies**
   ```bash
   composer install
   ```

2. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL credentials (`DB_DATABASE=cargotrace`) and optional `CARGOTRACE_DELAY_THRESHOLD_HOURS=12`.

3. **Create Database & Run Migrations + Seeders**
   ```sql
   CREATE DATABASE cargotrace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Start the Development Server**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000`.

---

## Demo Accounts

All seeded accounts use the password: `password123`

| Role | Email | Capabilities |
| :--- | :--- | :--- |
| **Admin** | `admin@cargotrace.test` | Full access: users, carriers, locations, shipments, audit logs |
| **Operator** | `operator@cargotrace.test` | Manage shipments, status transitions, tracking events, exceptions |
| **Customer** | `customer@cargotrace.test` | View own shipments, route maps, timelines, notifications |

Sample public tracking number: `MAER240115ABC123` (visit `/track` or `GET /api/track/MAER240115ABC123`).

---

## REST API Endpoints

Import `docs/postman_collection.json` into Postman to test all endpoints.

- **Auth**: `POST /api/register`, `POST /api/login`, `POST /api/logout`, `GET /api/user`
- **Shipments**: `GET /api/shipments`, `POST /api/shipments`, `GET /api/shipments/{id}`, `PUT/PATCH /api/shipments/{id}`, `DELETE /api/shipments/{id}`, `PATCH /api/shipments/{id}/status`, `GET /api/shipments/dashboard`
- **Tracking**: `GET /api/shipments/{id}/tracking`, `POST /api/shipments/{id}/tracking`, `GET /api/track/{trackingNumber}`
- **Exceptions**: `GET /api/shipments/{id}/exceptions`, `POST /api/shipments/{id}/exceptions`, `PATCH /api/exceptions/{id}`
- **Carriers & Locations**: `GET/POST /api/carriers`, `GET/POST /api/locations`, `POST /api/locations/geocode`
- **Notifications**: `GET /api/notifications`, `PATCH /api/notifications/{id}`, `POST /api/notifications/read-all`

---

## Running Automated Tests

Create the test database once:
```sql
CREATE DATABASE IF NOT EXISTS cargotrace_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Run the full PHPUnit suite:
```bash
php artisan test
```

---

## Known Limitations & Future Work

- **Limitations**: Carrier tracking polling uses simulated endpoints; email/SMS notification channels are modeled in schema but only `in_app` is active in MVP.
- **Future Work**: Queue-based email notifications, webhook ingestion for real carrier APIs, and PDF Bill of Lading export.

---

## Attribution

- [Laravel Framework](https://laravel.com) & [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Tailwind CSS](https://tailwindcss.com)
- [Leaflet.js](https://leafletjs.com) & [OpenStreetMap](https://www.openstreetmap.org/copyright)
- [Chart.js](https://www.chartjs.org)
- [Nominatim Geocoding API](https://nominatim.openstreetmap.org) & [REST Countries API](https://restcountries.com)
