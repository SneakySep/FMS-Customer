# FMS Customer

Customer-facing portal for **Priority Handling Logistics**: a server-rendered
PHP front end backed by a FastAPI + Supabase API.

A customer signs in and sees every request they have with the company, what
needs their attention, and where each shipment stands — instead of emailing an
agent.

> **Status: pre-production.** Login is a development token shim and
> per-customer scoping is not enforced yet. Read [Known gaps](#known-gaps)
> before treating this as customer-ready.

## Stack

| Layer | Technology |
|---|---|
| API | FastAPI, Uvicorn (Python 3.12+) |
| Data | Supabase (PostgreSQL) |
| Auth | Supabase-issued JWT, verified locally with HS256 |
| Portal | PHP 8.2 + Apache, server-rendered |
| Styling | Tailwind CSS (CDN), Inter, Font Awesome 6 |

## Layout

```
.
├─ backend-api/                FastAPI application
│  ├─ app/
│  │  ├─ main.py               app, CORS, router wiring
│  │  ├─ config/config.py      env-backed Settings (pydantic-settings)
│  │  ├─ database/supabase.py  Supabase / Redis / Gemini clients
│  │  ├─ middleware/security.py JWT verification + role normalisation
│  │  ├─ routes/               health, customers, dashboard
│  │  └─ schema/customer.py    response models
│  ├─ scripts/mint_dev_token.py local development JWT
│  ├─ Dockerfile
│  ├─ requirements.txt
│  └─ .env.example
├─ frontend/                   PHP portal (see frontend/README.md)
│  ├─ login.php  logout.php
│  ├─ src/controllers/         guard, fetch, expose variables
│  ├─ src/views/               markup only, never fetch
│  ├─ src/components/landing/  public sign-in page sections
│  ├─ src/helpers/             format, api, jwt, guard, flash
│  └─ assets/{css,js,image}    includes landing.css + login.js
└─ docker-compose.yml          backend + portal stack
```

## Quick start

Requirements: **Python 3.12+** and **Docker Desktop**. PHP is only needed if
you want to run the portal outside Docker.

```powershell
git clone https://github.com/SneakySep/FMS-Customer.git
cd FMS-Customer

# 1. Python environment (lives inside backend-api/)
cd backend-api
python -m venv myvenv
.\myvenv\Scripts\Activate.ps1      # macOS/Linux: source myvenv/bin/activate
pip install -r requirements.txt

# 2. Configuration (both files are gitignored)
Copy-Item .env.example .env
Copy-Item ../frontend/.env.example ../frontend/.env
#    macOS/Linux: cp .env.example .env && cp ../frontend/.env.example ../frontend/.env
#    Edit .env and fill in the Supabase, Redis, SMTP and Gemini values.

# 3. Stack (from the repository root: builds the API + portal containers)
cd ..
docker compose up --build -d

# 4. Sign in
cd backend-api
python scripts/mint_dev_token.py
```

Open <http://localhost:8080>, paste the token, and you are in. The API's
interactive docs are at <http://localhost:8000/docs>.

`backend-api/app/config/config.py` reads `.env` from the **current working
directory**, so start Uvicorn from `backend-api/`.

## Configuration

### Backend — `backend-api/.env`

Every key is required; the app will not start until each has a value.

| Key | Purpose |
|---|---|
| `SUPABASE_JWT_SECRET` | Verifies every Bearer token (HS256) |
| `SUPABASE_URL_2` | Supabase project URL |
| `SUPABASE_KEY_2` | Anon key (RLS-bound) |
| `SUPABASE_SERVICE_KEY_2` | Service-role key — server-side only |
| `UPSTASH_REDIS_REST_URL` | Upstash Redis REST endpoint |
| `UPSTASH_REDIS_REST_TOKEN` | Upstash Redis token |
| `SMTP_SENDER` | Notification sender address |
| `SMTP_PASSWORD` | SMTP password |
| `GEMINI_API_KEY` | Google Gemini key |

### Portal — `frontend/.env`

| Key | Default | Purpose |
|---|---|---|
| `APP_NAME` | `Priority Handling Customer Portal` | Browser title and sidebar brand |
| `APP_TIMEZONE` | `Asia/Manila` | Timezone for rendered dates |
| `PUBLIC_API_URL` | `http://localhost:8000` | API base for client-side fetches |
| `INTERNAL_API_URL` | `http://backend:8000` | API base for PHP cURL inside Docker |

## API

All `/api/v1/*` routes require `Authorization: Bearer <jwt>` **except** the
three auth endpoints below, which are public.

| Method | Path | Returns |
|---|---|---|
| `GET` | `/` | Service banner |
| `GET` | `/health` | `{"status": "ok"}` |
| `POST` | `/api/v1/auth/login` | Verifies email/password, emails an OTP |
| `POST` | `/api/v1/auth/verify-otp` | Verifies the OTP, returns the session JWT |
| `POST` | `/api/v1/auth/resend-otp` | Re-sends the OTP (30s cooldown) |
| `GET` | `/api/v1/customers` | Inquiries, newest first (`?status=`, `?search=`) |
| `GET` | `/api/v1/customers/stats` | Total and per-status counts |
| `GET` | `/api/v1/customers/{id}` | One inquiry |
| `GET` | `/api/v1/customer/dashboard/campaigns` | Live promotions |

`search` matches reference code, origin, destination, cargo, company, contact
and email.

## Features today

- **Dashboard** — active / needs-attention / delivered / next-pickup KPIs, an
  exception banner derived only from real data, server-side status filters and
  search, clickable rows, mobile cards.
- **Request detail** — five-step progress, route and cargo, estimate, assigned
  agent, contact details and a copy-reference button.
- **Promotions** — published, non-expired campaigns from the API.
- **Sign-in** — email + password, backed by the customer accounts the Super Admin
  provisions, with a one-time code by email, a resend button with a cooldown, and
  a 15-minute lockout after repeated failures. The sign-in page doubles as a
  capability walkthrough (capabilities, UI mocks, roadmap), dark-first with a
  light/dark toggle that shares the portal's `ph-theme` choice.
- **Dark mode**, responsive from 390px up.

## Known gaps

- **No per-customer scoping.** `inquiries.customer_id` is `NULL` on every row,
  so the portal currently returns *all* inquiries, not the signed-in
  customer's. This must be fixed in the schema and the query before a real
  customer uses it.
- **Shipments, bookings, quotes and documents** are sidebar "Soon" entries
  because the backend endpoints do not exist yet.
- **CORS is open** (`allow_origins=["*"]`) for local development. Restrict it
  before deploying.

## Tests

Run the backend suite (from `backend-api/`, venv active):

```powershell
.\myvenv\Scripts\python.exe -m pytest app/test -v
```

Check every PHP file the way CI does:

```powershell
Get-ChildItem -Recurse frontend -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## Contributing

Keep the layering: controllers fetch and expose variables, views only render.
Match the token policy in [frontend/README.md](frontend/README.md) — all colour
comes from `assets/css/tokens.css`; status is a semantic tone, not a colour
picked in the view.

CI lints every PHP file, byte-compiles the Python package and runs the backend
pytest suite on each push.

## License

Proprietary. © 2026 Priority Handling Logistics Inc. All rights reserved.
See [LICENSE](LICENSE).