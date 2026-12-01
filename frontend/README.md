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

## Colour and type system

Every page loads `assets/css/tokens.css` **first** (portal and auth). Components
consume the tokens through `includes/tailwind_config.php`; they never hardcode a
hex or reach for a raw `slate-*` utility in new work.

| Layer | Weight | Tokens |
|---|---|---|
| Neutral field | 60% | `--c-canvas`, `--c-surface`, `--c-inset`, `--c-border*` |
| Chrome | 30% | `--c-chrome*` (sidebar, footer in dark, fixed dark surfaces) |
| Action + state | 10% | `--c-action*`, semantic badge tints |

Status is a **tone**, not a class string chosen in the view.
`inquiry_status_meta()` returns `label`, `tone` and `icon`; the `.badge`
component in `portal.css` maps the tone onto one token family.

| Freight state | Tone |
|---|---|
| Delivered / closed won | `success` |
| In transit, booked, in review, contacted | `info` |
| Quote ready, negotiating, awaiting docs/carrier | `warning` |
| Overdue pickup, delayed, customs hold | `critical` |
| New, cancelled, closed-lost | `neutral` |

Rules that keep it from drifting back:

1. **Colour means state, never category.** A hue that does not change when the
   data changes is decoration and should not be there.
2. **Icon + label + tint, never colour alone.** Every badge keeps its text, so
   meaning survives colour-blindness and greyscale printing.
3. **Overdue is critical, not warning.** `row_tone` drives the table's 3px rail;
   `status_tone` drives the badge. A red badge always says "Pickup overdue",
   never paints the word "In transit" red.
4. **Type floor: 12px content, 11px uppercase labels, 13px table primary.**
   Money, references and counts use `tabular-nums slashed-zero`.
5. **Every text pair is >= 4.5:1 in both themes**, placeholders included. The
   ratios live beside the values in `tokens.css`.
6. **No `dark:` variants in new components.** `html.dark` swaps token values, so
   a component is authored once.

`assets/css/dark.css` remains only as a compatibility shim for legacy slate
markup. New work must not add to it.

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
- Dark mode: `.dark` on `<html>`, applied pre-paint by `includes/theme_boot.php`.
  The palette lives in `assets/css/tokens.css`; `assets/css/dark.css` is a
  compatibility shim for legacy slate markup only.
- `assets/css/tokens.css` loads first on every page and is the single source of
  colour, type-size and geometry values. Tailwind's config maps to it, so
  `bg-surface`, `text-ink-muted`, `border-line` etc. resolve per theme.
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