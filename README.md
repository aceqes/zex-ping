# Zexon Ping Demo

Minimal demo: Vue 3 frontend sends device pings to a Laravel 13 API backed by MySQL.

## Requirements

- Docker & Docker Compose

## Quick Start

Copy `.env.example` to `.env` and fill in the values:

```bash
cp .env.example .env
# edit .env with your secrets
docker-compose up --build
```

Or run directly with inline env vars (single command):

```bash
DB_PASSWORD=secret APP_KEY=base64:yourkey docker-compose up --build
```

- **Frontend**: http://localhost:5173
- **Backend API**: http://localhost:8000/api/ping

## API

### POST /api/ping

**Request body** (JSON):

```json
{
  "uuid": "23bcd985-9aa8-4381-851d-141e063441cb",
  "battery_percent": 87
}
```

**Response** (201):

```json
{
  "status": "ok"
}
```

## Design Decisions

- **Controller → Service → Model** — separation of concerns; controller handles HTTP (validation, response), service holds business logic
- **MySQL 8** with Docker healthcheck — backend waits for DB to be ready before running migrations
- **CORS open (`*`)** — acceptable for a demo; frontend (`:5173`) and backend (`:8000`) run on different ports
- **In-memory SQLite for tests** — fast, isolated test runs without touching the real database (`phpunit.xml`)
- **No authentication** — stateless API by design, as specified
- **Native `fetch`** in Vue — no axios dependency needed for a single POST request
- **`crypto.randomUUID()`** for client-side UUID generation — built-in browser API, no external library
- **Secrets externalized** — `DB_PASSWORD` and `APP_KEY` are passed via `.env` file (gitignored), not hardcoded in `docker-compose.yml`

## Key Files

| File | Purpose |
|------|---------|
| `backend/app/Http/Controllers/PingController.php` | Request validation + JSON response |
| `backend/app/Services/PingService.php` | Business logic (persist ping) |
| `backend/app/Models/Ping.php` | Eloquent model |
| `backend/database/migrations/2026_03_24_000000_create_pings_table.php` | DB schema |
| `backend/routes/api.php` | Route definition |
| `backend/config/cors.php` | CORS configuration |
| `frontend/src/App.vue` | Entire frontend UI |

## Run Tests

```bash
docker-compose exec backend php artisan test
```

## Check Stored Pings

```bash
docker-compose exec db mysql -uroot -p$DB_PASSWORD zexon -e "SELECT * FROM pings ORDER BY created_at DESC;"
```

## Stack

- Laravel 13 (PHP 8.3, MySQL 8)
- Vue 3.5 (Vite, Composition API)
- Docker (nginx + PHP-FPM, Node 22 Alpine)
