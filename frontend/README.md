# Customer Portal (frontend)

PHP 8.2 + Apache, server-rendered. Same shape as the Freight frontend: each page
is a thin view under `src/views/customer/components/<Section>/`, backed by a
controller in `src/controllers/customer/` that guards the session, calls the
FastAPI backend and exposes variables. Views never fetch.

## Run it

```powershell
# From the repository root — builds and starts the API + portal containers.
docker compose up --build -d
```

Open <http://localhost:8080> → redirects to `/login.php`.

Prefer running the API on the host for auto-reload? Stop the Compose backend
first (`docker compose stop backend`), then start it yourself from `backend-api/`:

```powershell
# From backend-api/, venv active
.\myvenv\Scripts\python.exe -m uvicorn app.main:app --host 0.0.0.0 --port 8000
```

## Sign in

Login is a real email + password flow backed by the portal API, mirroring
Freight:

1. `login.php` posts the credentials to `POST /api/v1/auth/login`.
2. The backend verifies them with Supabase Auth and emails a 6-digit OTP.
3. `otp_verification.php` posts the code to `POST /api/v1/auth/verify-otp`,
   which returns the signed session token.

Customer accounts are provisioned by the Super Admin in the Freight console
(the "Create Account" action on a pending ticket), which creates the Supabase
Auth user and the matching `customer_profiles` row. Both projects share the same
Supabase project, so the portal authenticates those accounts directly.

Too many failed attempts locks the email for 15 minutes (`account_locked.php`);
the code can be re-sent from the verification screen.

> In development the OTP is also printed to the backend logs, so you can sign in
> even when SMTP is unavailable:
>
> ```powershell
> docker compose logs -f backend   # look for "DEBUG OTP"
> ```

## Pages

| URL | Controller | State |
|---|---|---|
| `/login.php` | `controllers/auth/login_controller.php` | email + password |
| `/otp_verification.php` | `controllers/auth/otp_controller.php` | one-time code |
| `/account_locked.php` | — | lockout notice |
| `/logout.php` | `controllers/auth/logout_controller.php` | done |
| `/src/views/customer/components/Overview/dashboard.php` | `controllers/customer/dashboard_controller.php` | done |
| `/src/views/customer/components/Requests/request_detail.php?id=<uuid>` | `controllers/customer/request_detail_controller.php` | done |

Sidebar items without a page are rendered as disabled "Soon" entries rather
than links to 404s.

## What "needs your attention" means

The amber banner and the second KPI are derived, never invented. A request
qualifies when either:

- its status is `quoted` — a quote is waiting on the customer; or
- its `pickup_datetime` has passed while the request is still open.

Nothing else produces a warning. If neither applies the banner renders zero
bytes and the KPI reads 0.

## Data

| UI | Endpoint |
|---|---|
| KPI strip, attention banner, freight contact | `GET /api/v1/customers` (unfiltered) |
| Requests table + filters | `GET /api/v1/customers?status=&search=` |
| Request detail | `GET /api/v1/customers/{id}` |
| Promotions | `GET /api/v1/customer/dashboard/campaigns` |
| Status pill counts | `GET /api/v1/customers/stats` |

All of the above require a Bearer token. The dashboard fetches its feeds in one
`curl_multi` round trip via `make_api_requests_parallel()`.

**Filters narrow the table only.** When a filter is active the unfiltered list
is fetched alongside it, so the KPIs and banner keep describing the whole
account. Search matches reference code, origin, destination and cargo as well as
company/contact.

> Known gap: `inquiries.customer_id` is `NULL` on every row, so "the whole
> account" is currently every inquiry. Per-customer scoping has to land in the
> backend before this portal is shown to a real customer.

## Colour policy

The palette is borrowed from Freight (near-black rail, near-white page, graphite
dark ramp) but the accent layer is deliberately smaller than Freight's, which
carries seven accent families. Here there are three roles and no others:

| Role | Value | Where it may appear |
|---|---|---|
| Action | `#0066FF` / hover `#0052CC` (`brand-blue`) | links, primary buttons, active nav, current step, focus rings |
| Attention | amber text on `bg-amber-50`, dot `bg-amber-500` | the attention banner, passed pickup dates, and the single tinted status chip |
| Complete | dot `bg-emerald-500` only | delivered |

Everything else is slate. Rose is reserved for failed API calls and the logout
confirm — never content.

Rules that keep it from drifting back:

1. **Colour means state, never category.** A hue that does not change when the
   data changes is decoration and should not be there.
2. **Status is a neutral chip plus a dot.** `inquiry_status_meta()` in
   `src/helpers/format.php` is the single source; only `attention` is tinted.
3. **KPI icons are monochrome.** The amber ring on *Needs your input* is the
   only colour in the strip.
4. **One interactive blue.** No `sky`, `indigo`, `violet`, `purple` or `teal`
   anywhere — a grep for them in `frontend/src` should return nothing.
5. **Nothing below `slate-500` for text a customer reads.** `slate-400`/`300`
   are for icons and other decoration only.
6. **No gradients** except a photograph with a colour wash over it (login), the
   way Freight does it.

Dark mode needs no per-element work: `assets/css/dark.css` remaps the slate
classes globally, so a neutral chip and a `slate-500` label both resolve to the
graphite ramp automatically.

## Layout

```
frontend/
├─ index.php  login.php  logout.php
├─ assets/{css,js,image}
├─ docker/php-dev.ini          # mounted by compose, not baked into the image
└─ src/
   ├─ bootstrap.php            # SRC_ROOT / FRONTEND_ROOT
   ├─ components/              # head, top_header, footer, auth/, landing/
   ├─ config/                  # .env loader, API endpoint map
   ├─ controllers/auth|customer
   ├─ helpers/                 # api_helper, guard, jwt, flash, format
   ├─ includes/                # header, sidebar, footer, alerts, theme_boot
   ├─ services/SidebarService.php
   └─ views/customer/components/
      ├─ Overview/{dashboard,kpi_cards,attention_banner,recent_requests,campaign_carousel,account_card}.php
      └─ Requests/request_detail.php
```

## Notes

- Tailwind (CDN), FontAwesome 6 and Inter come from public CDNs, matching
  Freight. Fine for development; compile a stylesheet before production.
- Dark mode: `.dark` on `<html>`, applied pre-paint by `includes/theme_boot.php`,
  palette in `assets/css/dark.css`.
- The public landing/sign-in page (`login.php`) is **dark-first**, so it does not
  rely on the slate remap in `dark.css`. It owns its palette through the
  `lp-*` tokens in `assets/css/landing.css` (light in `:root`, dark in
  `html.dark`) and carries the shared theme toggle, writing the same `ph-theme`
  key so the choice follows the user into the portal.
- Landing sections live in `src/components/landing/` (`top_nav`, `capabilities`,
  `walkthrough`, `coming_soon`, `closing_cta`) and are included by `login.php`.
  The auth pages (`login.php`, `otp_verification.php`, `account_locked.php`) all
  reuse the `lp-*` palette. Page behaviour is in `assets/js/login.js` (password
  toggle, submit state) and `assets/js/otp.js` (digit-only input, resend
  cooldown); the theme switch is `assets/js/theme_toggle.js`.
- `frontend/.env` is gitignored; `.env.example` documents every key.